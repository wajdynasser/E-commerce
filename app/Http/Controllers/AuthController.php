<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * عرض صفحة تسجيل المستخدم.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * تنفيذ تسجيل المستخدم.
     */
    public function register(Request $request)
    {
        $request->validate([
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'email'          => 'required|string|email|max:255|unique:users',
            'password'       => 'required|string|min:8|confirmed',
            'profile_image'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user = new User();
        $user->first_name         = $request->first_name;
        $user->last_name          = $request->last_name;
        $user->email              = $request->email;
        $user->password           = Hash::make($request->password);
        $user->email_verified_at  = now();
        $user->role_id            = 3; // role_id 3 = user (مثلاً)
        $user->is_active          = true;

        if ($request->hasFile('profile_image')) {
            $user->uploadProfileImage($request->file('profile_image'));
        }

        $user->save();

        // تسجيل الدخول تلقائيًا
        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectBasedOnRole();
    }

    /**
     * عرض صفحة تسجيل الدخول.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * تنفيذ عملية تسجيل الدخول.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'تم تعطيل حسابك مؤقتًا.']);
            }

            return $this->redirectBasedOnRole();
        }

        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة.']);
    }

    /**
     * تسجيل الخروج.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    /**
     * عرض صفحة طلب إعادة تعيين كلمة المرور.
     */
    public function showLinkRequestForm()
    {
        return view('auth.password.email');
    }

    /**
     * إرسال رابط إعادة تعيين كلمة المرور.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * عرض نموذج إعادة تعيين كلمة المرور.
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.password.reset')->with([
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * تنفيذ عملية إعادة تعيين كلمة المرور.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * التوجيه بناءً على نوع الدور + احترام intended URL.
     */
    protected function redirectBasedOnRole()
    {
        $user = Auth::user();

        // Strict redirect by role (no intended)
        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    }
}

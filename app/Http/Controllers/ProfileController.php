<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * عرض الملف الشخصي للمستخدم الحالي.
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    /**
     * عرض صفحة تعديل الملف الشخصي.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * تحديث بيانات الملف الشخصي.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name'       => 'required|string|max:255',
            'last_name'        => 'required|string|max:255',
            'email'            => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|string|min:8',
            'new_password'     => 'nullable|string|min:8|confirmed',
            'profile_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // التحقق من كلمة المرور الحالية قبل التحديث
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->with('error', 'كلمة المرور الحالية غير صحيحة');
            }
            $user->password = Hash::make($request->new_password);
        }

        // تحديث البيانات الأساسية
        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        $user->email      = $request->email;

        // تحديث صورة الملف الشخصي
        if ($request->hasFile('profile_image')) {
            $user->deleteProfileImage();
            $user->uploadProfileImage($request->file('profile_image'));
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }
}

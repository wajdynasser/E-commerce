<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ColorController extends Controller
{
    // Show all colors
    public function index()
    {
        $colors = Color::orderBy('name')->paginate(15);
        return view('admin.colors.index', compact('colors'));
    }

    // Show create color form
    public function create()
    {
        return view('admin.colors.create');
    }

    // Store new color
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:50', 'unique:colors'], // adjust in update
            'hex_code' => ['required', 'string', 'regex:/^#(?:[0-9A-Fa-f]{3}){1,2}$/'],
            'swatch'   => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:1024'],
            'is_main'  => ['sometimes', 'boolean'],
        ], [
            'hex_code.regex' => 'رمز اللون يجب أن يكون بصيغة HEX صحيحة مثل #FFF أو #FFFFFF.',
        ]);

        $color = Color::create($validated);

        // Handle swatch upload
        if ($request->hasFile('swatch')) {
            $path = $request->file('swatch')->store('color-swatches', 'public');
            $color->update(['swatch_path' => $path]);
        }

        // Reset main color if needed
        if ($color->is_main) {
            Color::where('id', '!=', $color->id)->update(['is_main' => false]);
        }

        return redirect()->route('admin.colors.index')->with('success', 'تم إضافة اللون بنجاح');
    }

    // Show color details
    public function show(Color $color)
    {
        $color->load(['variants', 'images']);
        return view('admin.colors.show', compact('color'));
    }

    // Show edit color form
    public function edit(Color $color)
    {
        return view('admin.colors.edit', compact('color'));
    }

    // Update color
    public function update(Request $request, Color $color)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:50', 'unique:colors'], // adjust in update
            'hex_code' => ['required', 'string', 'regex:/^#(?:[0-9A-Fa-f]{3}){1,2}$/'],
            'swatch'   => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:1024'],
            'is_main'  => ['sometimes', 'boolean'],
        ], [
            'hex_code.regex' => 'رمز اللون يجب أن يكون بصيغة HEX صحيحة مثل #FFF أو #FFFFFF.',
        ]);

        $color->update($validated);

        // Update swatch if a new one uploaded
        if ($request->hasFile('swatch')) {
            // delete old file after successful upload to avoid orphan if store fails
            $newPath = $request->file('swatch')->store('color-swatches', 'public');
            if ($color->swatch_path && $newPath) {
                Storage::disk('public')->delete($color->swatch_path);
            }
            $color->update(['swatch_path' => $newPath]);
        }

        // Reset main color if needed
        if ($request->boolean('is_main')) {
            Color::where('id', '!=', $color->id)->update(['is_main' => false]);
        }

        return redirect()->route('admin.colors.show', $color)->with('success', 'تم تحديث اللون بنجاح');
    }

    // Soft delete color (do NOT delete swatch file)
    public function destroy(Color $color)
    {
        // Prevent deletion if used in products
        if ($color->variants()->exists() || $color->images()->exists()) {
            return back()->withErrors(['color' => 'لا يمكن حذف لون مستخدم في منتجات']);
        }

        $color->delete();

        return redirect()->route('admin.colors.index')->with('success', 'تم حذف اللون بنجاح');
    }

    // =========================
    // Trash / Restore / Force Delete
    // =========================

    // List trashed colors
    public function trashed()
    {
        $colors = Color::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate(15);

        return view('admin.colors.trashed', compact('colors'));
    }

    // Restore a trashed color
    public function restore($id)
    {
        $color = Color::onlyTrashed()->findOrFail($id);
        $color->restore();

        return redirect()->route('admin.colors.trashed')->with('success', 'تم استعادة اللون بنجاح');
    }

    // Permanently delete a trashed color (delete file + row)
    public function forceDelete($id)
    {
        $color = Color::onlyTrashed()->findOrFail($id);

        if ($color->swatch_path && Storage::disk('public')->exists($color->swatch_path)) {
            Storage::disk('public')->delete($color->swatch_path);
        }

        $color->forceDelete();

        return redirect()->route('admin.colors.trashed')->with('success', 'تم حذف اللون نهائيًا');
    }
}

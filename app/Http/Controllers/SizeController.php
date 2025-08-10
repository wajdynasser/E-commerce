<?php

namespace App\Http\Controllers;

use App\Http\Requests\SizeRequest;
use App\Models\Size;

class SizeController extends Controller
{
    public function index()
    {
        $sizes = Size::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.sizes.index', compact('sizes'));
    }

    public function create()
    {
        return view('admin.sizes.create');
    }

    public function store(SizeRequest $request)
    {
        Size::create($request->validated());
        return redirect()->route('admin.sizes.index')->with('success', 'تم إضافة الحجم بنجاح');
    }

    public function edit(Size $size)
    {
        return view('admin.sizes.edit', compact('size'));
    }

    public function update(SizeRequest $request, Size $size)
    {
        $size->update($request->validated());
        return redirect()->route('admin.sizes.index')->with('success', 'تم تحديث الحجم');
    }

    public function destroy(Size $size)
    {
        $size->delete();
        return redirect()->route('admin.sizes.index')->with('success', 'تم حذف الحجم');
    }
}

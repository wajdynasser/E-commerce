<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with(['permissions', 'users'])->paginate(10);
        $permissions = Permission::all();

        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:roles',
            'description' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create($request->only('name', 'description'));
        $role->permissions()->sync($request->permissions);

        return redirect()->route('admin.roles.index')
            ->with('success', 'تم إنشاء الدور بنجاح');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all();
        $role->load('permissions');
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:roles,name,' . $role->id,
            'description' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update($request->only('name', 'description'));
        $role->permissions()->sync($request->permissions);

        return redirect()->route('admin.roles.index')
            ->with('success', 'تم تحديث الدور بنجاح');
    }

    // Soft delete role
    public function destroy(Role $role)
    {
        $role->permissions()->detach();
        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'تم حذف الدور بنجاح');
    }

    // =========================
    // Trash / Restore / Force Delete
    // =========================

    // View trashed roles
    public function trashed()
    {
        $roles = Role::onlyTrashed()
            ->with('permissions')
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('admin.roles.trashed', compact('roles'));
    }

    // Restore a trashed role
    public function restore($id)
    {
        $role = Role::onlyTrashed()->findOrFail($id);
        $role->restore();

        return redirect()->route('admin.roles.trashed')
            ->with('success', 'تم استعادة الدور بنجاح');
    }

    // Permanently delete a role
    public function forceDelete($id)
    {
        $role = Role::onlyTrashed()->findOrFail($id);

        // Make sure no users are assigned before permanent deletion
        if ($role->users()->exists()) {
            return back()->withErrors([
                'role' => 'لا يمكن الحذف النهائي لدور مرتبط بمستخدمين'
            ]);
        }

        $role->permissions()->detach();
        $role->forceDelete();

        return redirect()->route('admin.roles.trashed')
            ->with('success', 'تم حذف الدور نهائيًا');
    }
}

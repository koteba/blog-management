<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        if (! auth()->user()->can('manage settings') && ! auth()->user()->hasRole('System Admin')) {
            return redirect(route('error'));
        }

        $roles = Role::orderBy('name')->paginate(20);
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        if (! auth()->user()->can('manage settings') && ! auth()->user()->hasRole('System Admin')) {
            return redirect(route('error'));
        }

        $permissions = Permission::orderBy('name')->get()->groupBy(function($p){
            $parts = explode(' ', $p->name);
            return $parts[1] ?? $p->name;
        });

        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        if (! auth()->user()->can('manage settings') && ! auth()->user()->hasRole('System Admin')) {
            return redirect(route('error'));
        }

        $data = $request->validate([
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'nullable|array'
        ]);

        $role = Role::create(['name' => $data['name']]);
        if (! empty($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }

        return redirect()->route('roles.index')->with('success', 'تم إنشاء الدور بنجاح');
    }

    public function edit(Role $role)
    {
        if (! auth()->user()->can('manage settings') && ! auth()->user()->hasRole('System Admin')) {
            return redirect(route('error'));
        }

        $permissions = Permission::orderBy('name')->get()->groupBy(function($p){
            $parts = explode(' ', $p->name);
            return $parts[1] ?? $p->name;
        });

        $rolePermissions = $role->permissions->pluck('name')->toArray();
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        if (! auth()->user()->can('manage settings') && ! auth()->user()->hasRole('System Admin')) {
            return redirect(route('error'));
        }

        $data = $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array'
        ]);

        $role->update(['name' => $data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'تم تعديل الدور بنجاح');
    }

    public function destroy(Role $role)
    {
        if (! auth()->user()->can('manage settings') && ! auth()->user()->hasRole('System Admin')) {
            return redirect(route('error'));
        }

        $role->delete();
        return redirect()->route('roles.index')->with('delete', 'تم حذف الدور');
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Controllers\BackPanel;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminDashboard extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.list', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles'],
            'permissionid' => ['array'],
            'permissionid.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = Role::create(['name' => $validated['name']]);

        if (!empty($validated['permissionid'])) {
            $role->syncPermissions(Permission::whereIn('id', $validated['permissionid'])->pluck('name')->toArray());
        }

        return redirect()->back()->with('message', 'Role created successfully');
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all();
        return view('admin.roles.update', compact('role', 'permissions'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'permissionid' => ['array'],
            'permissionid.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->update(['name' => $validated['name']]);

        if (!empty($validated['permissionid'])) {
            $role->syncPermissions(Permission::whereIn('id', $validated['permissionid'])->pluck('name')->toArray());
        } else {
            $role->syncPermissions([]);
        }

        return redirect()->route('back-panel.roles.index')->with('message', 'Role updated successfully');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->back()->with('message', 'Role deleted successfully');
    }

    /**
     * Show the form for assigning roles to users.
     */
    public function roleassign()
    {
        $roles = Role::all();
        $users = User::all();
        return view('admin.assignrole.create', compact('roles', 'users'));
    }

    /**
     * Assign a role to a user.
     */
    public function assign(Request $request)
    {
        $validated = $request->validate([
            'userid' => ['required', 'integer', 'exists:users,id'],
            'roleid' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $user = User::findOrFail($validated['userid']);
        $role = Role::findOrFail($validated['roleid']);

        $user->syncRoles([$role->name]);

        return redirect()->back()->with('message', 'Role assigned successfully');
    }
}

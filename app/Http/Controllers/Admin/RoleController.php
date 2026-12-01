<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\{Permission, Role};
use App\Support\Audit;

class RoleController extends Controller
{
    // The code refers to these names, so they can't be renamed or deleted
    // Referenced by the code, so they can't be renamed or deleted
        private const PROTECTED = ['super-admin', 'admin', 'manager', 'rider'];

        // Always hold every permission, so they can't be edited either
        private const LOCKED = ['super-admin', 'admin'];

    private function groups()
    {
        return Permission::orderBy('name')->pluck('name')
            ->groupBy(fn ($name) => Str::before($name, '.'));
    }

    public function index()
    {
        return view('admin.roles.index', [
            'roles'     => Role::withCount(['users', 'permissions'])->orderBy('name')->get(),
            'protected' => self::PROTECTED,
        ]);
    }

    public function create()
    {
        return view('admin.roles.create', [
            'groups'    => $this->groups(),
            'protected' => self::PROTECTED,
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name'          => ['required', 'alpha_dash', 'max:50', 'unique:roles,name'],
            'permissions'   => ['array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role = Role::create(['name' => strtolower($data['name']), 'guard_name' => 'web']);
        $role->syncPermissions($data['permissions'] ?? []);
        Audit::log('created', $role, new: ['permissions' => $role->permissions->pluck('name')->all()]);

        return redirect()->route('admin.roles.index')->with('success', 'Role created.');
    }

    public function edit(Role $role)
    {
        abort_if(in_array($role->name, self::LOCKED), 403, 'This role always has every permission and cannot be edited.');

        return view('admin.roles.edit', [
            'role'      => $role,
            'groups'    => $this->groups(),
            'checked'   => $role->permissions->pluck('name')->all(),
            'protected' => self::PROTECTED,
        ]);
    }

    public function update(Request $r, Role $role)
    {
        abort_if(in_array($role->name, self::LOCKED), 403, 'This role always has every permission and cannot be edited.');

        $oldName  = $role->name;
        $oldPerms = $role->permissions->pluck('name')->all();

        $rules = [
            'permissions'   => ['array'],
            'permissions.*' => ['exists:permissions,name'],
        ];
        if (! in_array($role->name, self::PROTECTED)) {
            $rules['name'] = ['required', 'alpha_dash', 'max:50', Rule::unique('roles', 'name')->ignore($role->id)];
        }
        $data = $r->validate($rules);

        if (isset($data['name'])) {
            $role->update(['name' => strtolower($data['name'])]);
        }
        $role->syncPermissions($data['permissions'] ?? []);

        if ($oldName !== $role->name) {
            Audit::log('updated', $role, ['name' => $oldName], ['name' => $role->name]);
        }
        $newPerms = $role->permissions->pluck('name')->all();
        if (array_diff($oldPerms, $newPerms) || array_diff($newPerms, $oldPerms)) {
            Audit::log('permissions_changed', $role, ['permissions' => $oldPerms], ['permissions' => $newPerms]);
        }

        return redirect()->route('admin.roles.index')->with('success', 'Role updated.');
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, self::PROTECTED)) {
            return back()->withErrors('Built-in roles cannot be deleted.');
        }
        if ($role->users()->exists()) {
            return back()->withErrors('Remove this role from its accounts before deleting it.');
        }

        Audit::log('deleted', $role, ['permissions' => $role->permissions->pluck('name')->all()]);

        $role->delete();

        return back()->with('success', 'Role deleted.');
    }
}
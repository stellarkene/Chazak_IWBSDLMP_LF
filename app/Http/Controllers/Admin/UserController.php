<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Delivery, Order, User};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\{Permission, Role};

class UserController extends Controller
{
    private const SUPER = 'super-admin';

    private function rules(?User $user = null): array
    {
        return [
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password'      => [$user ? 'nullable' : 'required', Password::min(8)],
            'roles'         => ['array'],
            'roles.*'       => [Rule::exists('roles', 'name'), Rule::notIn([self::SUPER])],
            'permissions'   => ['array'],
            'permissions.*' => [Rule::exists('permissions', 'name')],
        ];
    }

    // Only the super admin may open or change the super admin account
    private function guardSuper(Request $r, User $user): void
    {
        abort_if(
            $user->hasRole(self::SUPER) && ! $r->user()->hasRole(self::SUPER),
            403,
            'Only the super admin can edit this account.'
        );
    }

    private function formData(?User $user = null): array
    {
        return [
            'roles'     => Role::where('name', '!=', self::SUPER)->orderBy('name')->pluck('name'),
            'groups'    => Permission::orderBy('name')->pluck('name')
                                ->groupBy(fn ($name) => Str::before($name, '.')),
            'userRoles' => $user?->getRoleNames()->all() ?? [],
            'checked'   => $user?->getDirectPermissions()->pluck('name')->all() ?? [],
            'isSelf'    => $user && $user->id === auth()->id(),
            'isSuper'   => $user && $user->hasRole(self::SUPER),
        ];
    }

    public function index()
    {
        return view('admin.users.index', [
            'users' => User::with(['roles', 'permissions'])->orderBy('name')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.users.create', $this->formData());
    }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules());

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => bcrypt($data['password']),
        ]);
        $user->syncRoles($data['roles'] ?? []);
        $user->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('admin.users.index')->with('success', 'Account created.');
    }

    public function edit(Request $r, User $user)
    {
        $this->guardSuper($r, $user);

        return view('admin.users.edit', $this->formData($user) + ['user' => $user]);
    }

    public function update(Request $r, User $user)
    {
        $this->guardSuper($r, $user);

        $data = $r->validate($this->rules($user));

        $user->fill(['name' => $data['name'], 'email' => $data['email']]);
        if (! empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }
        $user->save();

        // Roles and permissions are locked for your own account and for the super admin
        if ($user->id !== $r->user()->id && ! $user->hasRole(self::SUPER)) {
            $user->syncRoles($data['roles'] ?? []);
            $user->syncPermissions($data['permissions'] ?? []);
        }

        return redirect()->route('admin.users.index')->with('success', 'Account updated.');
    }

    public function destroy(Request $r, User $user)
    {
        if ($user->hasRole(self::SUPER)) {
            return back()->withErrors('The super admin account cannot be deleted.');
        }

        if ($user->id === $r->user()->id) {
            return back()->withErrors('You cannot delete your own account.');
        }

        if (Order::where('created_by', $user->id)->exists()
            || Delivery::where('rider_id', $user->id)->exists()) {
            return back()->withErrors('This account has order or delivery records and cannot be deleted.');
        }

        $user->tokens()->delete();
        $user->delete();

        return back()->with('success', 'Account deleted.');
    }
}
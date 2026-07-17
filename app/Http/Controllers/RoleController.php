<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::withCount('users')->orderBy('name')->get();

        return view('roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('roles.create', [
            'role' => new Role(['permissions' => []]),
            'catalog' => config('permissions'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_system'] = false;

        Role::create($data);

        return redirect()->route('roles.index')->with('success', __('Role created.'));
    }

    public function edit(Role $role): View
    {
        return view('roles.create', [
            'role' => $role,
            'catalog' => config('permissions'),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $this->validated($request);

        // System roles keep their slug; the admin role always keeps full access.
        if (! $role->is_system) {
            $data['slug'] = $role->slug; // slug is immutable once created
        } else {
            unset($data['slug']);
        }
        if ($role->slug === 'admin') {
            $data['permissions'] = ['*'];
        }

        $role->update($data);

        return redirect()->route('roles.index')->with('success', __('Role updated.'));
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->is_system) {
            return back()->with('error', __('System roles cannot be deleted.'));
        }
        if ($role->users()->exists()) {
            return back()->with('error', __('Reassign users before deleting this role.'));
        }

        $role->delete();

        return back()->with('success', __('Role deleted.'));
    }

    private function validated(Request $request): array
    {
        $valid = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string'],
        ]);

        // Keep only permissions that exist in the catalog.
        $allowed = Role::allPermissionKeys();
        $valid['permissions'] = array_values(array_intersect($valid['permissions'] ?? [], $allowed));

        return $valid;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'role';
        $slug = $base;
        $i = 1;
        while (Role::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}

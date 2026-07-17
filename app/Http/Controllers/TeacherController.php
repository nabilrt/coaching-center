<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Teachers are users assigned the "teacher" role, with extra profile fields.
 * They populate the teacher dropdowns on subjects and batches.
 */
class TeacherController extends Controller
{
    public function index(): View
    {
        $teachers = User::with('roleModel')
            ->where('role', 'teacher')
            ->withCount(['subjects', 'batches'])
            ->orderBy('name')->paginate(20);

        return view('teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        return view('teachers.create', ['teacher' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'teacher';
        $data['role_id'] = Role::where('slug', 'teacher')->value('id');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        User::create($data);

        return redirect()->route('teachers.index')->with('success', __('Teacher added.'));
    }

    public function edit(User $teacher): View
    {
        return view('teachers.create', compact('teacher'));
    }

    public function update(Request $request, User $teacher): RedirectResponse
    {
        $data = $this->validated($request, $teacher);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo')) {
            if ($teacher->photo) {
                Storage::disk('public')->delete($teacher->photo);
            }
            $data['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        $teacher->update($data);

        return redirect()->route('teachers.index')->with('success', __('Teacher updated.'));
    }

    public function destroy(User $teacher): RedirectResponse
    {
        if ($teacher->photo) {
            Storage::disk('public')->delete($teacher->photo);
        }
        $teacher->delete();

        return back()->with('success', __('Teacher deleted.'));
    }

    private function validated(Request $request, ?User $teacher): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($teacher?->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'designation' => ['nullable', 'string', 'max:100'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'joining_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'password' => [$teacher ? 'nullable' : 'required', Password::defaults()],
        ]);
    }
}

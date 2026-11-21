<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::withCount('enrollments');

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('last_name')
            ->paginate(per_page())
            ->withQueryString();

        return view('admin.users.index', ['users' => $users]);
    }

    public function create(): View
    {
        return view('admin.users.create', ['user' => new User]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'suffix' => $validated['suffix'] ?? null,
            'email' => strtolower($validated['email']),
            'contact_number' => $validated['contact_number'] ?? null,
            'password' => $validated['password'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'user_created',
            "Created user account {$user->email} ({$user->role})",
            ['user_id' => $user->id]
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Account for {$user->full_name} created successfully.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $updates = [
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'suffix' => $validated['suffix'] ?? null,
            'email' => strtolower($validated['email']),
            'contact_number' => $validated['contact_number'] ?? null,
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (! empty($validated['password'])) {
            $updates['password'] = $validated['password'];
        }

        // Prevent an admin from locking themselves out.
        if ($user->id === $request->user()->id && $validated['status'] !== 'active') {
            return redirect()->route('admin.users.edit', $user)
                ->with('error', 'You cannot deactivate your own account.');
        }

        $user->update($updates);

        app(ActivityLogger::class)->log(
            $request->user(),
            'user_updated',
            "Updated user account {$user->email}",
            ['user_id' => $user->id]
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Account for {$user->full_name} updated successfully.");
    }
}

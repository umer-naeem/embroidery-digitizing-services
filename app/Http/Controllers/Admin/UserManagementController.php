<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->latest()->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'is_admin' => ['required', 'in:0,1'],
        ]);

        $isAdmin = (bool) (int) $validated['is_admin'];

        if ($user->is($request->user()) && ! $isAdmin) {
            return back()->withErrors(['is_admin' => 'You cannot remove your own admin access from this screen.']);
        }

        $user->update(['is_admin' => $isAdmin]);

        return back()->with('status', 'User updated.');
    }
}

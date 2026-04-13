<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        // Prevent self-demotion
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $request->validate([
            'is_admin' => 'required|boolean',
        ]);

        $user->is_admin = $request->is_admin;
        $user->save();

        $role = $user->is_admin ? 'Admin' : 'User';
        return back()->with('success', "User {$user->name} role updated to {$role}.");
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function users()
    {
        $pendingUsers = User::where('status', 'pending')->get();
        $approvedUsers = User::where('status', 'approved')->where('role', 'student')->get();

        return view('admin.users', compact('pendingUsers', 'approvedUsers'));
    }

    public function approveUser(Request $request, User $user)
    {
        $user->update(['status' => 'approved']);
        return back()->with('success', "User {$user->email} approved.");
    }

    public function rejectUser(Request $request, User $user)
    {
        $user->update(['status' => 'rejected']);
        return back()->with('success', "User {$user->email} rejected.");
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\View\View;

class StatusCheckController extends Controller
{
    public function show(): View
    {
        return view('auth.status');
    }

    public function check(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Using a generic message to prevent enumeration
            return back()->with('status_message', 'If an account exists for this email, its status is: Pending');
        }

        $statusMessage = match($user->status) {
            'approved' => 'Your account is Approved. You can now login.',
            'rejected' => 'Your account registration was Rejected.',
            default => 'Your account is currently Pending approval.',
        };

        return back()->with('status_message', $statusMessage);
    }
}

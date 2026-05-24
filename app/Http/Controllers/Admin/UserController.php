<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function disable2FA(User $user)
    {
        $user->requires_2fa = false;
        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
        $user->two_factor_locked_until = null;
        $user->two_factor_attempts = 0;
        $user->save();

        return back()->with('success', "2FA disabled successfully for {$user->name}.");
    }

    public function enable2FA(User $user)
    {
        $user->requires_2fa = true;
        $user->save();

        return back()->with('success', "2FA enabled successfully for {$user->name}.");
    }
}

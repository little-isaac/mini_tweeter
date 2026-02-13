<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display the specified user's profile and their tweets.
     */
    public function show(User $user)
    {
        $user->loadCount('tweets');
        $tweets = $user->tweets()->latest()->paginate(15);

        return view('users.show', compact('user', 'tweets'));
    }
}

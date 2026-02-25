<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Show the user profile.
     */
    public function show()
    {
        $id = Auth::user()->id;
        $user = User::find($id);

      

        $roles = $user->getRoleNames();
        $permissions = $user->getAllPermissions();

        // dd(auth()->user()->getRoleNames());

        // var_dump($roles);
        return view('pages.profile', compact('user', 'roles', 'permissions'));
    }
}

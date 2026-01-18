<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function signupForm()
    {
        return view('forms');
    }

    public function submitForm(Request $request)
    {
        $username = $request->input('username');
        $email = $request->input('email');
        $fullName = $request->input('name');
        $fatherName = $request->input('father_name');

        // Save data to database
        $user = User::create([
            'username' => $username,
            'email' => $email,
            'name' => $fullName,
            'father_name' => $fatherName
        ]);

        return redirect('/users');
    }

    public function list()
    {
        $users = User::all();

        return view('users', ['users' => $users]);
    }
}

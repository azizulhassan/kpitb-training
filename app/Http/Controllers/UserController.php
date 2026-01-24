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

    public function delete($id)
    {
        $user = User::find($id);

        $user->delete();

        // $users = User::all();

        return redirect()->to('users');
    }

    public function edit($id) {
        $user = User::find($id);

        return view('edit', ['user' => $user]);
    }

    public function update($id, Request $request)
    {
        $user = User::find($id);

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->username = $request->input('username');
        $user->father_name = $request->input('father_name');

        $user->update();

        return redirect()->to('users');
    }
}

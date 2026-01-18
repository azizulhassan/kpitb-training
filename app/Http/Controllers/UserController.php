<?php

namespace App\Http\Controllers;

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

        echo "Username: " . $username . "<br>";
        echo "Email: " . $email . "<br>";
        echo "Full Name: " . $fullName . "<br>";
        echo "Father's Name: " . $fatherName . "<br>";
        // return view('info');
    }
}

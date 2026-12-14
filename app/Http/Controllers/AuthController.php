<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register_form()
    {
        return view("auth.register");
    }

    public function login_form()
    {
        return view("auth.login");
    }
    //register user
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', "min:3", "string"],
            'email' => ['required', "email", "unique:users,email"],
            'password' => ['required',  'confirmed',]
        ]);


        //register user and redirect to login
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);


        return redirect()->route("show_login_form")->with("success", "Successfully registered");
    }


    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        //login
        if (!Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email or password is wrong.']);
        }
        //login is successfully
        $request->session()->regenerate();
        return redirect()->route("dashboard.index");
    }

    //logout
    public function logout(Request $request)
    {
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('show_login_form');
    }
}

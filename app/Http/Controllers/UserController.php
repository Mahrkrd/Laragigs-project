<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    // Show Register/Create Register
    public function create(){
    return view('users.register');
}
    // Create New User
    public function store(Request $request){
            $formfields = $request->validate([
           'name' => 'required|min:3',
           'email' => ['required', 'email', Rule::unique('users', 'email')],
           'password' => 'required|confirmed|min:8'
        ]);

        // Hash Password
        $formfields['password'] = bcrypt($formfields['password']);

        // Create User
        $user = User::create($formfields);

        Auth::login($user);
        
        return redirect('/')->with('message', 'User Created And Logged in Successfully!');

    }

        // Logout User
        public function logout(Request $request){
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with('message', 'You Have Been Logged Out!');
        }

        // Show login Form
        public function login(){
            return view('users.login');
        }

        // Authenticate Users
        public function authenticate(Request $request){
            $formfields = $request->validate([
           'email' => ['required', 'email'],
           'password' => 'required'
        ]);

        
        if(Auth::attempt($formfields)) {
            $request->session()->regenerate();

            return redirect('/')->with('message', 'You are now login');
        }

        return back()->withErrors(['email' => 'Invalid Credentials.'])->onlyInput('email');

        }
}
    
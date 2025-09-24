<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Validator;


class UserAuthentication extends Controller
{
    public function loginpage(){
        return view('/');
    }
    
    public function loginprocess(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $credentials=$request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))->with('message', 'Login Successfully');
        }

        else{
            return back()->with('error', 'Invalid Credentials');
            // $request->session()->regenerate();
            // return redirect()->intended(route('dashboard'))->with('message', 'Login Successfully');
        }
    }

    public function successlogin(){
        return redirect()->intended(route('dashboard'));
    } 

    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('/')->with('message', 'logout Successfully');; 
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{
    public function loginShow(){
       if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('Admin.dashboard')
            : redirect()->route('User.dashboard');
    }
       return view('LoginView');
    }

    public function registration(){
        return view('registerView');
    }

    public function processRegister(request  $request){
       $validator=Validator::make($request->all(),[
           'name' => 'required|string|max:20',
           'email' => 'required|email|unique:users,email',
           'password' => 'required|confirmed|min:5',
       ]);

       if($validator->fails()){
        //  return back()->with('error' , 'registration fail ');
        return back()->withErrors($validator)->withInput();
       }

        User::create([
           'name' => $request->name,
           'email' => $request->email,
           'password' => Hash::make($request->password),
           'role' => 'user'
        ]);

        return redirect('login')->with('success' , 'Registeration successfully ');
    }

    public function authenticate(Request $request){
             $validator=Validator::make($request->all(),[
                 'email' => 'required|email',
                 'password' => 'required'
             ]);
              if($validator->fails()){
                return back()->withErrors($validator)->withInput();
              }
              if(Auth::attempt(['email' => $request->email , 'password' => $request->password])){
                  $request->session()->regenerate();

                 return Auth::user()->role ==='admin'
                 ? redirect()->route('Admin.dashboard')
                 : redirect()->route('User.dashboard');
              }
          return back()->with('error' , 'ether email and password not valide')->withInput();

    }

    public function dashboard(){
        return view('Userdashboard');
    }

    public function admindashboard(){
        return view('Admindashboard');
    }

    public function logout(request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }




}

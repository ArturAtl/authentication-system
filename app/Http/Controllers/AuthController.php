<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function autenticate(Request $request){
        $validacao = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]);

        if(Auth::attempt($validacao)){
            $request->session()->regenerate();

            return redirect()->route('dashboard.index');
        }

        throw ValidationException::withMessages([
            'credentials' => 'Desculpe, credenciais invalidas.'
        ]);
    }

    public function register(){
        return view('auth.register');
    }

    public function store(Request $request){
        
        $validacao = $request->validate([
            'name' => 'required|string|max:255', 
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = User::create($validacao);

        Auth::login($user);

        return redirect()->route('dashboard.index');
    }

    public function logout(Request $request){
        Auth::logout();


        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('register');
    }
}

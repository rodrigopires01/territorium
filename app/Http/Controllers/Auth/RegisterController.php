<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create(){
        return view('auth.register');
    }

    public function store(Request $request){

        if (!config('app.registration_enabled')) {
            abort(403, 'O registo de novas contas encontra-se temporariamente encerrado.');
        }

        $validated = $request->validate(
            [
                'firstname' => ['required', 'string', 'max:255'],
                'lastname'  => ['required', 'string', 'max:255'],
                'username'  => ['required', 'string', 'max:255', 'unique:users,username'],
                'email'     => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'password'  => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'firstname.required' => 'O primeiro nome é obrigatório.',
                'lastname.required'  => 'O apelido é obrigatório.',
                'username.required'  => 'O nome de utilizador é obrigatório.',
                'username.unique'    => 'Este nome de utilizador já se encontra registado.',
                'email.required'     => 'O endereço de e-mail é obrigatório.',
                'email.email'        => 'Introduza um endereço de e-mail válido.',
                'email.unique'       => 'Este endereço de e-mail já se encontra registado.',
                'password.required'  => 'A palavra-passe é obrigatória.',
                'password.min'       => 'A palavra-passe deve ter pelo menos :min caracteres.',
                'password.confirmed' => 'A confirmação da palavra-passe não coincide.',
            ]
        );

        $user = User::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'researcher'
        ]);

        Auth::login($user);

        return redirect('/');
    }
}

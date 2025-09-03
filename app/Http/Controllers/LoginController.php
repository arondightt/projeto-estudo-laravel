<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        // Lógica de autenticação
    }
    public function logout()
    {
        // Lógica de logout
    }
    public function passwordForgot()
    {
        // Lógica para recuperação de senha
    }
}

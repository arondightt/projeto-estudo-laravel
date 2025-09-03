@extends('layout.app')

@section('content')
<main class="container-fluid form-login-container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-12 col-md-6 col-lg-4">
            <form method="POST" action="{{ route('login') }}" 
                  class="p-4 rounded shadow form-custom">
                @csrf
                <h3 class="text-center mb-4">Login</h3>

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <small><a href="#">Cadastre-se</a></small>

                <button type="submit" class="btn btn-primary w-100">Entrar</button>
                <div class="d-flex justify-content-center">
                    <span><small><a href="{{ route('password.request') }}">Esqueceu sua senha?</a></small></span>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('styles')
    @vite('resources/css/login.css')
@endpush
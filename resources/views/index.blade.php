@extends('layout.app')

@section('content')
<div class="container-fluid landing-img">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-6 text-center text-white">
                <h1 class="display-4">Projeto laravel</h1>
                <p class="lead">Projeto com crud basico para estudo do framework.</p>
            </div>
        </div>
    </div>
</div>
<main class="container-fluid my-1">
    <div class="row justify-content-around g-3">
        <article class="col-12 col-md-6 col-lg-4 p-4 border rounded shadow-sm article-block">
            <div class="article-title">
                <h3>Landing page</h3>
            </div>
            <div class="article-content">
                <p>Artigo informativo do projeto.</p>
                <p>A ideia do projeto é :</p>
                <ul>
                    <li>Testar consumo de API externo</li>
                    <li>Fazer login</li>
                    <li>Implementar um CRUD básico</li>
                    <li>Fazer testes</li>
                    <li>O que mais eu lembrar e esquecer de colocar aqui</li>
                </ul>
            </div>
        </article>

        <article class="col-12 col-md-6 col-lg-4 p-4 border rounded shadow-sm article-block">
            <div class="article-title">
                <h3>Área de login</h3>
            </div>
            <div class="article-content">
                <p>Página de login com autenticação básica.</p>
                <ul>
                    <li>Formulário de login</li>
                    <li>Validação de dados</li>
                    <li>Redirecionamento após login</li>
                    <li>Recuperação de senha</li>
                    <li>Cadastro básico</li>
                </ul>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <a href="{{ route('login') }}" class="btn btn-primary">Acessar</a>
            </div>
        </article>

        <article class="col-12 col-md-6 col-lg-4 p-4 border rounded shadow-sm article-block">
            <div class="article-title">
                <h3>Listagem de "clientes"</h3>
            </div>
            <div class="article-content">
                <p>Listagem de "clientes" cadastrados.</p>
                <ul>
                    <li>Página com lista de clientes com datatable</li>
                    <li>Cadastro de novos através de modal</li>
                    <li>Edição de clientes existentes</li>
                    <li>Exclusão de clientes</li>
                    <li>Validação de dados</li>
                    <li>Consumo de API externa para endereço (viacep)</li>
                </ul>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <a href="{{ route('client.index') }}" class="btn btn-primary">Acessar</a>
            </div>
        </article>
    </div>
</main>

@endsection

@push('styles')
    @vite('resources/css/home.css')
@endpush
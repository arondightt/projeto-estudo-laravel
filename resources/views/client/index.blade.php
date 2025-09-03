@extends('layout.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center mt-5 wrapper">
    <main class="text-center flex-grow-1">
        <h3>Lista de Clientes</h3>
        <p>Gerencie os dados dos clientes cadastrados.</p>
    </main>
    <div class="ms-2">
        <button type="button" class="btn btn-primary novo-cadastro" title="Novo" data-bs-toggle="modal" data-bs-target="#modal-form-cadastro">
            Novo
        </button>
    </div>
</div>
<main class="container wrapper">
    <table id="clientsTable" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>id</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Data de Nascimento</th>
                <th>Gênero</th>
                <th>Situação</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($clients as $client)
            <tr>
                <td>{{ $client->id }}</td>
                <td>{{ $client->nome }}</td>
                <td>{{ $client->cpf }}</td>
                <td>{{ $client->email }}</td>
                <td>{{ $client->telefone }}</td>
                <td>{{ $client->data_nascimento }}</td>
                <td>{{ $client->genero }}</td>
                <td>{{ $client->situacao }}</td>
                <td>
                    <button type="button" title="Editar" data-bs-toggle="modal" data-bs-target="#modal-form-cadastro" data-id="{{ $client->id }}">
                        <i class="fas fa-edit"></i>
                    </button>

                    <button type="button" title="Excluir" data-id="{{ $client->id }}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</main>

@endsection

@push('modals')
    @include('client.modals.create')
@endpush

@push('scripts')
   @vite(['resources/js/client.js'])
@endpush

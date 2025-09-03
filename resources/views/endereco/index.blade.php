@extends('layout.app')

@section('content')
<div class="wrapper">
    <h3>Lista de Endereços</h3>
</div>
<input type="button" value="Adicionar Endereço" data-bs-toggle="modal" data-bs-target="#modal-form-cadastro">
<div class="container">
    <h1>Endereços</h1>
    <table class="table" id="enderecosTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Rua</th>
                <th>Número</th>
                <th>Bairro</th>
                <th>Cidade</th>
                <th>Estado</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enderecos as $endereco)
            <tr>
                <td>{{ $endereco->id }}</td>
                <td>{{ $endereco->rua }}</td>
                <td>{{ $endereco->numero }}</td>
                <td>{{ $endereco->bairro }}</td>
                <td>{{ $endereco->cidade }}</td>
                <td>{{ $endereco->estado }}</td>
                <td>
                    <button class="btn btn-primary" data-id="{{ $endereco->id }}" data-bs-toggle="modal" data-bs-target="#modal-form-editar">Editar</button>
                    <button class="btn btn-danger" data-id="{{ $endereco->id }}" id="btn-delete">Excluir</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
@push('modals')
    @include('endereco.modals.create')
@endpush
@push('scripts')
    @vite('resources/js/endereco.js')
@endpush
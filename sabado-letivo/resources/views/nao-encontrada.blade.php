@extends('layouts.app')

@section('titulo', 'Pagina nao encontrada')

@section('conteudo')
    <h1>Pagina nao encontrada</h1>
    <p>A pagina solicitada nao existe.</p>
    <a href="{{ route('inicio') }}">Voltar ao inicio</a>
@endsection

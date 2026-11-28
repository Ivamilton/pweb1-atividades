@extends('layouts.app')

@section('titulo', $sistema)

@section('conteudo')
    <h1>{{ $sistema }}</h1>
    <p>{{ $tema }}</p>
@endsection

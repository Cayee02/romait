@extends('layouts.app')

@section('title', 'Nueva importación — Roma IT')

@section('content')
    <a href="{{ route('imports.index') }}" class="small text-decoration-none">&larr; Volver a importaciones</a>
    <h1 class="h3 mb-3">Nueva importación</h1>
    <livewire:import-wizard />
@endsection

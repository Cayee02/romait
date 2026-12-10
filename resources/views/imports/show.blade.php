@extends('layouts.app')

@section('title', 'Importación #'.$batch->id.' — Roma IT')

@section('content')
    <a href="{{ route('imports.index') }}" class="small text-decoration-none">&larr; Volver a importaciones</a>
    <h1 class="h3 mb-3">Importación #{{ $batch->id }} — {{ $batch->original_filename }}</h1>
    <livewire:import-wizard :batch="$batch" />
@endsection

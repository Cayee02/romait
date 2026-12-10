@extends('layouts.app')

@section('title', 'Importación desde Excel — Roma IT')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Importación desde Excel</h1>
        @can('create', App\Models\ImportBatch::class)
            <a href="{{ route('imports.create') }}" class="btn btn-primary">Nueva importación</a>
        @endcan
    </div>
    <livewire:import-batch-manager />
@endsection

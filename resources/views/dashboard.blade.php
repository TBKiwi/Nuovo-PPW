@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

    <p class="mb-4">Benvenuto nella tua dashboard, <span class="font-semibold">{{ Auth::user()->name }}</span>!</p>

    <!-- Progetti -->
    @if($projects->count())
        <h2 class="text-2xl font-semibold mt-6 mb-2">Progetti</h2>
        <ul class="space-y-2">
            @foreach($projects as $project)
                <li class="bg-white shadow rounded p-3">{{ $project->name }}</li>
            @endforeach
        </ul>
    @else
        <p class="text-gray-600">Nessun progetto ancora.</p>
    @endif

    <!-- Task -->
    @if($tasks->count())
        <h2 class="text-2xl font-semibold mt-6 mb-2">Task</h2>
        <ul class="space-y-2">
            @foreach($tasks as $task)
                <li class="bg-white shadow rounded p-3">
                    {{ $task->name }}
                    <span class="text-gray-500">(Progetto: {{ $task->project->name ?? 'N/D' }})</span>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-gray-600">Nessun task ancora.</p>
    @endif

    <!-- Pubblicazioni -->
    @if($publications->count())
        <h2 class="text-2xl font-semibold mt-6 mb-2">Pubblicazioni</h2>
        <ul class="space-y-2">
            @foreach($publications as $pub)
                <li class="bg-white shadow rounded p-3">{{ $pub->title }}</li>
            @endforeach
        </ul>
    @else
        <p class="text-gray-600">Nessuna pubblicazione ancora.</p>
    @endif
@endsection


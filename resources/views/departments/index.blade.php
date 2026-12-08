@extends('layouts.app')
@section('title', 'Departments')

@section('content')
<h1>Departments <span class="count">{{ $departments->count() }}</span></h1>

<div class="grid grid-3">
    @foreach ($departments as $department)
        <a class="card dept" href="{{ route('employees.index', ['department_id' => $department->id]) }}">
            <h2>{{ $department->name }} <small>{{ $department->code }}</small></h2>
            <p class="muted">{{ $department->description }}</p>
            <p><strong>{{ $department->employees_count }}</strong> employees &middot; {{ $department->location }}</p>
        </a>
    @endforeach
</div>
@endsection

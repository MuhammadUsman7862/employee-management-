@extends('layouts.app')
@section('title', 'Employees')

@section('content')
<h1>Employees <span class="count">{{ $employees->total() }}</span></h1>

<form method="GET" class="filters">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, email or code">

    <select name="department_id">
        <option value="">All departments</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>
                {{ $department->name }}
            </option>
        @endforeach
    </select>

    <select name="status">
        <option value="">All statuses</option>
        @foreach (['active', 'on_leave', 'terminated'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn">Filter</button>
    <a href="{{ route('employees.index') }}" class="btn btn-light">Reset</a>
</form>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Hire date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>{{ $employee->employee_code }}</td>
                    <td>
                        <a href="{{ route('employees.show', $employee) }}">
                            {{ $employee->first_name }} {{ $employee->last_name }}
                        </a>
                        <div class="muted">{{ $employee->email }}</div>
                    </td>
                    <td>{{ $employee->department->name }}</td>
                    <td>{{ $employee->designation->title }}</td>
                    <td>{{ $employee->hire_date->format('d M Y') }}</td>
                    <td><span class="badge badge-{{ $employee->status }}">{{ str_replace('_', ' ', $employee->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No employees found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pager">
    @if ($employees->previousPageUrl())
        <a class="btn btn-light" href="{{ $employees->previousPageUrl() }}">&larr; Previous</a>
    @endif
    <span>Page {{ $employees->currentPage() }} of {{ $employees->lastPage() }}</span>
    @if ($employees->nextPageUrl())
        <a class="btn btn-light" href="{{ $employees->nextPageUrl() }}">Next &rarr;</a>
    @endif
</div>
@endsection

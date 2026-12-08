@extends('layouts.app')
@section('title', $employee->first_name . ' ' . $employee->last_name)

@section('content')
<p><a href="{{ route('employees.index') }}">&larr; Back to employees</a></p>

<h1>
    {{ $employee->first_name }} {{ $employee->last_name }}
    <span class="badge badge-{{ $employee->status }}">{{ str_replace('_', ' ', $employee->status) }}</span>
</h1>

<div class="grid">
    <section class="card">
        <h2>Details</h2>
        <dl>
            <dt>Employee code</dt><dd>{{ $employee->employee_code }}</dd>
            <dt>Email</dt><dd>{{ $employee->email }}</dd>
            <dt>Phone</dt><dd>{{ $employee->phone ?? '-' }}</dd>
            <dt>Date of birth</dt><dd>{{ $employee->date_of_birth->format('d M Y') }}</dd>
            <dt>Gender</dt><dd>{{ ucfirst($employee->gender) }}</dd>
            <dt>Address</dt><dd>{{ $employee->address }}, {{ $employee->city }}, {{ $employee->country }}</dd>
        </dl>
    </section>

    <section class="card">
        <h2>Job</h2>
        <dl>
            <dt>Department</dt><dd>{{ $employee->department->name }}</dd>
            <dt>Designation</dt><dd>{{ $employee->designation->title }}</dd>
            <dt>Manager</dt>
            <dd>
                @if ($employee->manager)
                    <a href="{{ route('employees.show', $employee->manager) }}">
                        {{ $employee->manager->first_name }} {{ $employee->manager->last_name }}
                    </a>
                @else
                    -
                @endif
            </dd>
            <dt>Hire date</dt><dd>{{ $employee->hire_date->format('d M Y') }}</dd>
            <dt>Termination date</dt><dd>{{ $employee->termination_date?->format('d M Y') ?? '-' }}</dd>
            <dt>Salary</dt><dd>PKR {{ number_format($employee->salary) }}</dd>
        </dl>
    </section>
</div>

@if ($employee->subordinates->isNotEmpty())
<section class="card">
    <h2>Team ({{ $employee->subordinates->count() }})</h2>
    <ul class="plain">
        @foreach ($employee->subordinates as $member)
            <li><a href="{{ route('employees.show', $member) }}">{{ $member->first_name }} {{ $member->last_name }}</a></li>
        @endforeach
    </ul>
</section>
@endif

<section class="card table-wrap">
    <h2>Documents ({{ $employee->documents->count() }})</h2>
    <table>
        <thead>
            <tr><th>Type</th><th>Title</th><th>File</th><th>Size</th><th>Issued</th><th>Expires</th></tr>
        </thead>
        <tbody>
            @forelse ($employee->documents as $doc)
                <tr>
                    <td>{{ strtoupper($doc->document_type) }}</td>
                    <td>{{ $doc->title }}</td>
                    <td>{{ $doc->original_name }}</td>
                    <td>{{ number_format($doc->file_size / 1024) }} KB</td>
                    <td>{{ $doc->issued_date?->format('d M Y') ?? '-' }}</td>
                    <td>{{ $doc->expiry_date?->format('d M Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No documents.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection

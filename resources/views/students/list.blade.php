@extends('layouts.app')

{{-- Page title --}}
@section('page-title', 'Students')
@section('page-sub', 'View and manage all registered students')

{{-- Add student button --}}
@section('topbar-actions')
    <a href="{{ route('students.create') }}" class="btn-sms-primary">
        <i class="bi bi-person-plus"></i> Add Student
    </a>
@endsection

@section('content')

<div class="container-fluid py-1">

    {{-- ── TABLE CARD ── --}}
    <div class="card">

        {{-- Card header --}}
        <div class="card-header-custom">
            <span class="title">
                <i class="bi bi-table me-2" style="color:#3a8a5a"></i>All Students
            </span>
            {{-- Record count --}}
            <span style="font-size:11px;color:#6a7a68;background:#e8e4d8;padding:2px 11px;border-radius:20px;font-weight:600">
                {{ $students->count() }} records
            </span>
        </div>

        {{-- Search bar --}}
        <div style="padding:10px 20px;border-bottom:1px solid #ece6da;background:#fdfcf9">
            <form method="GET" action="{{ route('students.list') }}">
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">

                    {{-- Search input --}}
                    <div style="position:relative;flex:1">
                        <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#a09880;font-size:12px"></i>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search by name or email..."
                            class="form-control"
                            style="padding-left:34px;height:34px;font-size:13px;box-shadow:none">
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-sms-primary" style="height:34px;padding:0 14px;font-size:13px">
                        <i class="bi bi-search"></i> Search
                    </button>

                    {{-- Clear --}}
                    @if(request('search'))
                        <a href="{{ route('students.list') }}" class="btn-sms-outline" style="height:34px;padding:0 14px;font-size:13px">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                    @endif

                </div>
            </form>
        </div>

        <div class="card-body p-0">

            {{-- Students found --}}
            @if ($students->count() > 0)

                <div class="table-responsive">
                    <table class="sms-table">

                        {{-- Table head --}}
                        <thead>
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Age</th>
                                <th>Date Added</th>
                                <th class="text-center pe-4">Actions</th>
                            </tr>
                        </thead>

                        {{-- Table body --}}
                        <tbody>
                            @foreach ($students as $index => $student)
                                <tr>
                                    {{-- Row number --}}
                                    <td class="ps-4">
                                        <span class="badge-num">{{ $index + 1 }}</span>
                                    </td>

                                    {{-- Name --}}
                                    <td>
                                        <div class="fw-semibold" style="color:#1a3628">
                                            <i class="bi bi-person-circle me-1" style="color:#3a8a5a"></i>
                                            {{ $student->name }}
                                        </div>
                                    </td>

                                    {{-- Email --}}
                                    <td style="color:#7a8a78">
                                        <i class="bi bi-envelope me-1"></i>
                                        {{ $student->email }}
                                    </td>

                                    {{-- Age --}}
                                    <td>
                                        <span class="badge-age">{{ $student->age }} yrs</span>
                                    </td>

                                    {{-- Date --}}
                                    <td style="color:#8a8070">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ $student->created_at->format('M d, Y') }}
                                    </td>

                                    {{-- Actions --}}
                                    <td class="text-center pe-4">

                                        {{-- Edit --}}
                                        <a href="{{ route('students.edit', $student->id) }}" class="action-btn edit me-1">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('students.destroy', $student->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Delete this student?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn del">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            {{-- Empty state --}}
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        @if(request('search'))
                            <i class="bi bi-search display-4" style="color:#c8c0b0"></i>
                        @else
                            <i class="bi bi-people display-4" style="color:#c8c0b0"></i>
                        @endif
                    </div>

                    @if(request('search'))
                        <h5 class="fw-semibold" style="color:#1a3628">No results found</h5>
                        <p style="color:#8a8070;font-size:13px">
                            No students matched "<strong>{{ request('search') }}</strong>".
                        </p>
                        <a href="{{ route('students.list') }}" class="btn-sms-outline mt-2">
                            <i class="bi bi-x-circle"></i> Clear Search
                        </a>
                    @else
                        <h5 class="fw-semibold" style="color:#1a3628">No students yet</h5>
                        <p style="color:#8a8070;font-size:13px">Start by adding your first student.</p>
                        <a href="{{ route('students.create') }}" class="btn-sms-primary mt-2">
                            <i class="bi bi-plus-circle"></i> Add First Student
                        </a>
                    @endif
                </div>
            @endif

        </div>
    </div>

</div>

@endsection
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h4>Students</h4>
    <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
</div>

{{-- ================= SEARCH & FILTERS ================= --}}
<form method="GET" class="row g-2 mb-3">

    <div class="col-md-3">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search name / email / roll"
               value="{{ request('search') }}">
    </div>

    <div class="col-md-2">
        <select name="department" class="form-select">
            <option value="">Department</option>
            <option value="CS" {{ request('department')=='CS'?'selected':'' }}>CS</option>
            <option value="IT" {{ request('department')=='IT'?'selected':'' }}>IT</option>
            <option value="ME" {{ request('department')=='ME'?'selected':'' }}>ME</option>
        </select>
    </div>

    <div class="col-md-2">
        <select name="semester" class="form-select">
            <option value="">Semester</option>
            @for($i=1;$i<=8;$i++)
                <option value="{{ $i }}" {{ request('semester')==$i?'selected':'' }}>
                    {{ $i }}
                </option>
            @endfor
        </select>
    </div>

    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Status</option>
            <option value="1" {{ request('status')==='1'?'selected':'' }}>Active</option>
            <option value="0" {{ request('status')==='0'?'selected':'' }}>Inactive</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-dark w-100">Filter</button>
    </div>
</form>

{{-- ================= EXPORT & IMPORT (SEPARATE FORM) ================= --}}
<div class="mb-3 d-flex gap-2 align-items-center">

    <a href="{{ route('students.export') }}" class="btn btn-success btn-sm">
        Export Excel
    </a>

    <form method="POST"
          action="{{ route('students.import') }}"
          enctype="multipart/form-data"
          class="d-flex gap-2">
        @csrf
        <input type="file" name="file" required class="form-control form-control-sm">
        <button class="btn btn-primary btn-sm">Import Excel</button>
    </form>

</div>

{{-- ================= BULK ACTION FORM ================= --}}
<form method="POST" id="bulkForm">
@csrf

<div class="mb-2">
    <button formaction="{{ route('students.bulkDelete') }}"
            onclick="return confirm('Delete selected students?')"
            class="btn btn-danger btn-sm">
        Bulk Delete
    </button>

    <button formaction="{{ route('students.bulkStatus') }}"
            name="status" value="active"
            onclick="return confirm('Mark selected students as Active?')"
            class="btn btn-success btn-sm">
        Mark Active
    </button>

    <button formaction="{{ route('students.bulkStatus') }}"
            name="status" value="inactive"
            onclick="return confirm('Mark selected students as Inactive?')"
            class="btn btn-secondary btn-sm">
        Mark Inactive
    </button>
</div>

{{-- ================= STUDENT TABLE ================= --}}
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th><input type="checkbox" id="selectAll"></th>
            <th>Roll</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Dept</th>
            <th>Sem</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
    @forelse($students as $student)
        <tr>
            <td>
                <input type="checkbox"
                       name="ids[]"
                       value="{{ $student->id }}"
                       class="rowCheck">
            </td>
            <td>{{ $student->roll_number }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>{{ $student->department }}</td>
            <td>{{ $student->semester }}</td>
            <td>
                <span class="badge bg-{{ $student->status ? 'success' : 'secondary' }}">
                    {{ $student->status ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td>
                <a href="{{ route('students.edit', $student->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center text-muted">
                No students found
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

</form>

{{-- ================= PAGINATION ================= --}}
<div class="mt-3">
    {{ $students->appends(request()->query())->links() }}
</div>

@endsection

{{-- ================= JS ================= --}}
@push('scripts')
<script>
document.getElementById('selectAll').addEventListener('click', function () {
    document.querySelectorAll('.rowCheck')
        .forEach(cb => cb.checked = this.checked);
});
</script>
@endpush

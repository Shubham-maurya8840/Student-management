@extends('layouts.app')

@section('content')

<h4>Edit Student</h4>

<form method="POST" action="{{ route('students.update',$student->id) }}">
@csrf
@method('PUT')

<input class="form-control mb-2" name="name" value="{{ $student->name }}">
<input class="form-control mb-2" name="email" value="{{ $student->email }}">
<input class="form-control mb-2" name="phone" value="{{ $student->phone }}">

<select class="form-control mb-2" name="department">
    <option {{ $student->department=='CS'?'selected':'' }}>CS</option>
    <option {{ $student->department=='IT'?'selected':'' }}>IT</option>
</select>

<select class="form-control mb-2" name="semester">
    @for($i=1;$i<=8;$i++)
        <option value="{{ $i }}" {{ $student->semester==$i?'selected':'' }}>
            {{ $i }}
        </option>
    @endfor
</select>

<input class="form-control mb-2" name="gpa" value="{{ $student->gpa }}">

<button class="btn btn-primary">Update</button>
</form>

@endsection

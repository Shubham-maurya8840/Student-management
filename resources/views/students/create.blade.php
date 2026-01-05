@extends('layouts.app')

@section('content')

<h4>Add Student</h4>

<form method="POST" action="{{ route('students.store') }}">
@csrf

<input class="form-control mb-2" name="name" placeholder="Name">
<input class="form-control mb-2" name="email" placeholder="Email">
<input class="form-control mb-2" name="phone" placeholder="Phone">

<select class="form-control mb-2" name="department">
    <option value="CS">CS</option>
    <option value="IT">IT</option>
</select>

<select class="form-control mb-2" name="semester">
    @for($i=1;$i<=8;$i++)
        <option value="{{ $i }}">{{ $i }}</option>
    @endfor
</select>

<input class="form-control mb-2" name="gpa" placeholder="GPA">
<input type="date" class="form-control mb-2" name="admission_date">

<textarea class="form-control mb-2" name="address" placeholder="Address"></textarea>

<button class="btn btn-success">Save</button>
</form>

@endsection

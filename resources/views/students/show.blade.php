<h3>Student Details</h3>

<p><b>Name:</b> {{ $student->name }}</p>
<p><b>Email:</b> {{ $student->email }}</p>
<p><b>Phone:</b> {{ $student->phone }}</p>
<p><b>Status:</b> {{ $student->status ? 'Active' : 'Inactive' }}</p>

<a href="{{ route('students.index') }}">Back</a>

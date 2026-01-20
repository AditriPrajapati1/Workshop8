@extends('layouts.master')

@section('content')
<h2>Edit Student</h2>

<form method="POST" action="index.php?page=update&id={{ $student['id'] }}">
    <input type="text" name="name" value="{{ $student['name'] }}" required><br><br>
    <input type="email" name="email" value="{{ $student['email'] }}" required><br><br>
    <input type="text" name="course" value="{{ $student['course'] }}" required><br><br>
    <button class="btn">Update</button>
</form>
@endsection

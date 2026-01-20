@extends('layouts.master')

@section('content')
<h2>Add Student</h2>

<form method="POST" action="index.php?page=store">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="course" placeholder="Course" required><br><br>
    <button class="btn">Save</button>
</form>
@endsection

@extends('layouts.master')

@section('content')
<h2>Student List</h2>

<a href="index.php?page=create" class="btn">Add New Student</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student['id'] }}</td>
        <td>{{ $student['name'] }}</td>
        <td>{{ $student['email'] }}</td>
        <td>{{ $student['course'] }}</td>
        <td>
            <a href="index.php?page=edit&id={{ $student['id'] }}" class="btn">Edit</a>
            <a href="index.php?page=delete&id={{ $student['id'] }}"
               class="danger"
               onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    @endforeach
</table>
@endsection

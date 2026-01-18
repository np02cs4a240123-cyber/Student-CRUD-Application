@extends('layouts.master')

@section('content')
<form method="post" action="index.php?page=update&id={{ $student['id'] }}">
    <p><input type="text" name="name" value="{{ $student['name'] }}" required></p>
    <p><input type="email" name="email" value="{{ $student['email'] }}" required></p>
    <p><input type="text" name="course" value="{{ $student['course'] }}" required></p>
    <button type="submit">Update</button>
</form>
@endsection

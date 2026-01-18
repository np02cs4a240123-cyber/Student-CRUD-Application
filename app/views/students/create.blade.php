@extends('layouts.master')

@section('content')
<form method="post" action="index.php?page=store">
    <input name="name" placeholder="Name" required>
    <input name="email" placeholder="Email" required>
    <input name="course" placeholder="Course" required>
    <button type="submit">Save</button>
</form>
@endsection

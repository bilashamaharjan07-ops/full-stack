@extends('layout')

@section('title', 'Delete Learning Resource')

@section('content')

<h1>Delete Learning Resource</h1>

<p>Are you sure you want to delete this resource?</p>

<h3>{{ $resource['title'] }}</h3>

<form method="post">
    <button type="submit">Confirm Delete</button>
</form>

<p><a href="index.php">Cancel</a></p>

@endsection

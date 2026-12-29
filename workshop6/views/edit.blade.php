@extends('layout')

@section('title', 'Edit Learning Resource')

@section('content')

<h1>Edit Learning Resource</h1>

@if ($errors)
    <ul class="errors">
        @foreach ($errors as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" enctype="multipart/form-data">

    <label for="title">Title</label>
    <input type="text" id="title" name="title"
           value="{{ $title }}">
    <br><br>

    <label for="description">Description</label>
    <textarea id="description" name="description">{{ $description }}</textarea>
    <br><br>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">
    <br><br>

    <label for="alt">Alt Text</label>
    <input type="text" id="alt" name="alt"
           value="{{ $alt }}">
    <br><br>

    <label for="beginnerCourses">Beginner Courses</label>
    <input type="text" id="beginnerCourses" name="beginnerCourses"
           value="{{ $beginnerCourses }}">
    <br><br>

    <button type="submit">Save changes</button>

</form>

<p><a href="index.php">Back to Resources</a></p>

@endsection

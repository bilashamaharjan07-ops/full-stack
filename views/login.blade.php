@extends('layout')

@section('title', 'Login')

@section('content')

<div class="login-container">

    <h2>Login</h2>

    @if ($error)
        <p class="error">{{ $error }}</p>
    @endif

    <form method="post">

        <label>Username</label>
        <input type="text" name="username" placeholder="Username">

        <label>Password</label>
        <input type="password" name="password" placeholder="Password">

        <button type="submit">Login</button>

    </form>

</div>

@endsection

@extends('layouts.app')
@section('content')
    <h2>Halaman Login</h2>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif
    <div class="card">
    <div class="card-body">
     <form action="/login" method="post">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Password">
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
@endsection
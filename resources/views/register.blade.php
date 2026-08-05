@extends('layout.app')


@section('content')

    <h1 class="text-center my-3">Register Form</h1>

    <form action="{{ url('/submit') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" class="form-control" name="username" placeholder="Enter username" >
            <span class="text-danger">
                @error('username')
                    {{ $message }}
                @enderror
            </span>
        </div>

        <div class="mb-3">
            <input type="email" class="form-control" name="email" placeholder="Enter email" >
            <span class="text-danger">
                @error('email')
                    {{ $message }}
                @enderror
            </span>
        </div>

        <div class="mb-3">
            <input type="password" class="form-control" name="password" placeholder="Enter password" >
            <span class="text-danger">
                @error('password')
                    {{ $message }}
                @enderror
            </span>
        </div>

        <div class="mb-3">
            <input type="submit" class="btn btn-primary" value="click to register">
        </div>

    </form>
@endsection

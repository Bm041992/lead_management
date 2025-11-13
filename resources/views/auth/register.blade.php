@extends('layouts.guest')

@section('main')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('register') }}" id='registerForm' method='post'>
        @csrf
        <div class="mb-3 mt-3">
            <label for="uname" class="form-label">Username:</label>
            <input type="text" class="form-control" id="uname" placeholder="Enter username" name="name" value="{{ old('name') }}">
        </div>
        <div class="mb-3 mt-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required value="{{ old('email') }}">
        </div>
        <div class="mb-3">
            <label for="pwd" class="form-label">Password:</label>
            <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd" required>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Role:</label>
            <select class="form-control" id="role" placeholder="Enter role" name="user_role" required>
                <option value=''>Select</option>
                <option value='1' @if(old('user_role') == 1) selected @endif>Admin</option>
                <option value='2' @if(old('user_role') == 2) selected @endif>Agent</option>
            </select>
        </div>
        <div class="mb-3">
            <button name='submit' type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
         $(document).ready(function () {
            $('#registerForm').validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 3
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true,
                        minlength: 6
                    },
                    user_role: {
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: "Please enter your name",
                        minlength: "Name must be at least 3 characters"
                    },
                    email: {
                        required: "Please enter your email",
                        email: "Enter a valid email"
                    },
                    password: {
                        required: "Please enter a password",
                        minlength: "Password must be at least 6 characters"
                    },
                    user_role: {
                        required: "Please Select Role"
                    }
                },
                errorClass: "text-red-500 text-sm mt-1"
            });
        });
    </script>
@endpush
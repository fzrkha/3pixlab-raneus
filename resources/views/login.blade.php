@extends('layouts.app')
@section('title', 'Login')
@section('content')

<style>
    .login-wrapper {
        min-height: 80vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
    }

    .login-card {
        background-color: #FFFFFF;
        width: 100%;
        max-width: 450px;
        padding: 30px;
        border-radius: 20px;
        color: var(--main-dark);
    }

    .login-card h3 {
        color: var(--main-blue);
    }

    .login-card .form-control {
        border: 2px solid var(--main-blue);
        border-radius: 10px;
        padding: 12px;
    }

    .login-card .form-control:focus {
        border-color: var(--main-pink);
        box-shadow: none;
    }

    /* Button Login */
    .btn-login {
        background-color: var(--main-blue);
        color: #FFFFFF;
        border: 2px solid var(--main-blue);
        border-radius: 50px;
        padding: 10px 55px;
        font-weight: 600;
        transition: 0.2s;
    }

    .btn-login:hover {
        background-color: var(--main-pink);
        color: #FFFFFF;
        border: 2px solid var(--main-pink);
    }
</style>

<div class="login-wrapper">
    <div class="login-card">

        <h3 class="text-center fw-bold mb-4">3pixlab</h3>

        <form action="" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control" placeholder="Masukkan email">
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control" placeholder="Masukkan password">
            </div>

            <div class="text-center">
                <button type="submit" class="btn-login">
                    LOGIN
                </button>
                <p class="mt-2">
                    <a href="/" style="text-decoration:none; color: var(--main-pink)">Back</a>
                </p>
            </div>

        </form>

    </div>
</div>

@endsection
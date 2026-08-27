<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login | Student Management</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 430px;
        }

        .brand {
            text-align: center;
            margin-bottom: 25px;
        }

        .brand h1 {
            font-size: 28px;
            color: #111827;
            margin-bottom: 8px;
        }

        .brand p {
            color: #6b7280;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 14px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .card h2 {
            font-size: 24px;
            color: #111827;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px 14px;

            border: 1px solid #d1d5db;
            border-radius: 8px;

            font-size: 14px;
            outline: none;

            transition: 0.2s;
        }

        input:focus {
            border-color: #111827;

            box-shadow:
                0 0 0 3px rgba(17, 24, 39, 0.08);
        }

        .error-box {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;

            padding: 12px 15px;
            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 13px;
        }

        .error-box ul {
            padding-left: 18px;
        }

        .login-btn {
            width: 100%;

            background: #111827;
            color: white;

            border: none;
            border-radius: 8px;

            padding: 13px;

            font-size: 15px;
            font-weight: 600;

            cursor: pointer;

            transition: 0.2s;
        }

        .login-btn:hover {
            background: #1f2937;
        }

        .register-link {
            text-align: center;
            margin-top: 24px;

            color: #6b7280;
            font-size: 14px;
        }

        .register-link a {
            color: #111827;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .success {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;

            padding: 12px 15px;
            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 14px;
        }

        @media (max-width: 500px) {

            .card {
                padding: 25px;
            }

            .brand h1 {
                font-size: 24px;
            }
        }

    </style>

</head>


<body>


    <div class="container">


        <!-- BRAND -->

        <div class="brand">

            <h1>
                Student Management
            </h1>

            <p>
                Admission & Student Management System
            </p>

        </div>


        <!-- LOGIN CARD -->

        <div class="card">

            <h2>
                Welcome back
            </h2>

            <p class="subtitle">
                Login to access your dashboard.
            </p>


            <!-- SUCCESS MESSAGE -->

            @if (session('success'))

                <div class="success">

                    {{ session('success') }}

                </div>

            @endif


            <!-- ERRORS -->

            @if ($errors->any())

                <div class="error-box">

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- LOGIN FORM -->

            <form
                method="POST"
                action="/login"
            >

                @csrf


                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="login-btn"
                >
                    Login
                </button>


            </form>


            <!-- REGISTER -->

            <div class="register-link">

                Don't have an account?

                <a href="/register">
                    Create an account
                </a>

            </div>

            <!-- RESET -->

            <div class="reset-link" style="text-align:center; margin-top: 12px; font-size: 14px;">

                Forgot your password?

                <a href="/password/reset">
                    Reset Password
                </a>        
            </div>    


        </div>


    </div>


</body>

</html>
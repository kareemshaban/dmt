<!doctype html>
<html lang="en">

<head>
    <title>Login to Cashier-Mate System</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <link rel="stylesheet" href="{{ asset('assets/auth/css/style.css') }}">

    <style>
        @font-face {
            font-family: 'icomoon';
            src: url("{{ asset('assets/fonts/ArbFONTS-The-Sans-Plain.otf') }}");
            font-weight: normal;
            font-style: normal;
        }

        *:not(.fa) {
            font-family: 'icomoon' !important;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-image {
            background: url('{{ asset("assets/img/cashier.jpg") }}') no-repeat center center;
            background-size: cover;

            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .login-form-wrapper {
            background: white;
            padding: 100px 40px 100px 40px;
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.05);
        }

        .form-control {
            border-radius: 15px;
            color: black !important;
            background-color: white !important;
            border: 1px solid #ccc;
            padding: 10px 15px;
        }

        .form-control::placeholder {
            color: #888 !important;
            opacity: 1;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 25px;
            cursor: pointer;
            color: #999;
        }

        .form-group.position-relative {
            position: relative;
        }
    </style>
</head>

<body style="background: linear-gradient(135deg, #D268CA, #9B59B6, #6C5CE7);">
    <div class="container login-container">
        <div class="row w-100 shadow-lg rounded overflow-hidden">
            <!-- Form Column -->
            <div class="col-md-6 login-form-wrapper">
                <div class="text-center mb-4">
                    <h2 class="heading-section text-dark font-weight-bold">Cashier-Mate System</h2>
                    <p class="text-muted">Login to access the Cashier Mate</p>
                </div>
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <input type="email" class="form-control" placeholder="Email" name="email" required autofocus>
                    </div>

                    <div class="form-group position-relative">
                        <input type="password" class="form-control" placeholder="Password" name="password" id="password"
                            required>
                        <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="form-control btn btn-primary">Sign In</button>
                    </div>

                    <div class="form-group d-flex justify-content-between align-items-center">
                        <label class="checkbox-wrap checkbox-primary mb-0">Remember Me
                            <input type="checkbox" name="remember" id="remember" checked>
                            <span class="checkmark"></span>
                        </label>
                    </div>
                </form>
            </div>

            <!-- Image Column -->
            <div class="col-md-6 login-image d-none d-md-block">
                <!-- background image is applied via CSS -->
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/auth/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/auth/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/auth/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/auth/js/main.js') }}"></script>

    <script>
        // Toggle password visibility
        $(document).on('click', '.toggle-password', function () {
            let input = $("#password");
            const type = input.attr("type") === "password" ? "text" : "password";
            input.attr("type", type);
            $(this).toggleClass("fa-eye fa-eye-slash");
        });
    </script>
    <footer class="text-center mt-4 py-3" style="color: white; font-size: 18px;">
        &copy; {{ date('Y') }} Automation Home for Engineering Solutions. All rights reserved.
    </footer>
</body>

</html>

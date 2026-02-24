<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodpanda | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --panda-pink: #D70F64;
            --panda-pink-hover: #b00d52;
            --bg-gradient: linear-gradient(135deg, #fef2f4 0%, #fce7eb 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow-x: hidden;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
            z-index: 10;
        }

        .card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(215, 15, 100, 0.1);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background: transparent;
            border: none;
            padding: 40px 40px 20px;
            text-align: center;
        }

        .logo-placeholder {
            width: 80px;
            height: 80px;
            background: var(--panda-pink);
            border-radius: 20px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 40px;
            font-weight: 800;
            box-shadow: 0 10px 20px rgba(215, 15, 100, 0.3);
        }

        .card-title {
            color: #333;
            font-weight: 700;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .card-subtitle {
            color: #666;
            font-size: 14px;
        }

        .card-body {
            padding: 20px 40px 40px;
        }

        .form-label {
            font-weight: 500;
            color: #444;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 2px solid #eee;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--panda-pink);
            box-shadow: 0 0 0 4px rgba(215, 15, 100, 0.1);
            outline: none;
        }

        .btn-primary {
            background-color: var(--panda-pink);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--panda-pink-hover);
            transform: scale(1.02);
        }

        .alert-danger {
            border-radius: 12px;
            font-size: 14px;
            border: none;
            background-color: #fff1f2;
            color: var(--panda-pink);
            padding: 12px 16px;
            margin-bottom: 24px;
        }

        /* Decorative circles */
        .circle {
            position: absolute;
            border-radius: 50%;
            background: var(--panda-pink);
            opacity: 0.05;
            z-index: 1;
        }

        .circle-1 {
            width: 300px;
            height: 300px;
            top: -100px;
            right: -100px;
        }

        .circle-2 {
            width: 500px;
            height: 500px;
            bottom: -200px;
            left: -200px;
        }

        @media (max-width: 480px) {
            .card-body {
                padding: 20px;
            }
            .card-header {
                padding: 30px 20px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="circle circle-1"></div>
    <div class="circle circle-2"></div>

    <div class="login-container">
        <div class="card">
            <div class="card-header">
                <div class="logo-placeholder">f</div>
                <h1 class="card-title">Welcome back</h1>
                <p class="card-subtitle">Log in to Foodpanda to continue</p>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 list-unstyled">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-2">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label text-muted" for="remember" style="font-size: 13px;">
                                Remember me
                            </label>
                        </div>
                        <a href="#" class="text-decoration-none" style="color: var(--panda-pink); font-size: 13px; font-weight: 500;">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary">Log in</button>
                    
                    <div class="mt-4 text-center">
                        <p class="text-muted mb-0" style="font-size: 14px;">Don't have an account? <a href="#" class="text-decoration-none" style="color: var(--panda-pink); font-weight: 600;">Sign up</a></p>
                    </div>
                </form>
            </div>
        </div>
        <div class="text-center mt-4 text-muted" style="font-size: 12px;">
            &copy; {{ date('Y') }} Foodpanda. All rights reserved.
        </div>
    </div>
</body>
</html>
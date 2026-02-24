<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodpanda | Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --panda-pink: #D70F64;
            --panda-pink-hover: #b00d52;
            --bg-light: #f8f9fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
        }

        .navbar {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            color: var(--panda-pink) !important;
            font-weight: 800;
            font-size: 24px;
        }

        .nav-link {
            color: #333 !important;
            font-weight: 500;
            margin-left: 20px;
        }

        .logout-btn {
            background-color: var(--panda-pink);
            color: white !important;
            border-radius: 10px;
            padding: 8px 20px !important;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background-color: var(--panda-pink-hover);
            transform: translateY(-2px);
        }

        .dashboard-container {
            padding: 40px 0;
        }

        .welcome-card {
            background: white;
            border: none;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            background: var(--panda-pink);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .stats-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            height: 100%;
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .card-title {
            color: #666;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .card-value {
            color: #333;
            font-size: 24px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">foodpanda</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <span class="nav-link">Hi, {{ $user->name }}</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link logout-btn" href="{{ route('logout') }}">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container dashboard-container">
        <div class="welcome-card text-center">
            <div class="d-flex justify-content-center">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>
            <h2 class="fw-bold mb-2">Welcome Back, {{ $user->name }}!</h2>
            <p class="text-muted">You are successfully logged into your Foodpanda dashboard.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <p class="card-title">Account Email</p>
                    <p class="card-value">{{ $user->email }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <p class="card-title">Member Since</p>
                    <p class="card-value">{{ $user->created_at->format('M Y') }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <p class="card-title">Last Login</p>
                    <p class="card-value">{{ now()->format('d M, H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <div class="card bg-dark text-white border-0 rounded-4 overflow-hidden">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Session Information</h5>
                    <p class="text-secondary small">Below is your current session metadata for debugging purposes.</p>
                    <pre class="bg-black p-3 rounded-3 small mb-0" style="color: #0f0;">{{ json_encode(session()->all(), JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

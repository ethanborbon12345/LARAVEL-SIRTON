<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory</title>
    <style>
        :root {
            --up-maroon: #8A1538;
            --forest-green: #00573F;
            --gold-yellow: #FFCC33;
            --bg-light: #F8F9FA;
            --text-dark: #1A1A1A;
            --text-muted: #666666;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Optima', 'Candara', 'Segoe UI', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        h1, h2, h3, .serif-title {
            font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, serif;
            color: var(--up-maroon);
        }

        /* Navbar */
        .navbar {
            background-color: var(--up-maroon);
            color: #FFFFFF;
            padding: 1.2rem 2rem;
            border-bottom: 5px solid var(--gold-yellow);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            color: #FFFFFF;
            font-size: 1.75rem;
            letter-spacing: 0.5px;
        }

        /* Container & Card */
        .container {
            max-width: 1000px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
        }

        .card {
            background: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            border-top: 4px solid var(--forest-green);
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            border-radius: 5px;
            text-decoration: none;
            font-family: 'Optima', sans-serif;
            font-weight: bold;
            font-size: 0.95rem;
            cursor: pointer;
            border: none;
            transition: opacity 0.2s ease;
        }

        .btn:hover { opacity: 0.9; }
        .btn-green { background-color: var(--forest-green); color: #FFFFFF; }
        .btn-maroon { background-color: var(--up-maroon); color: #FFFFFF; }
        .btn-gold { background-color: var(--gold-yellow); color: var(--text-dark); }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.85rem; }

        /* Alerts */
        .alert-success {
            background-color: #E6F4EA;
            border-left: 5px solid var(--forest-green);
            color: var(--forest-green);
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 4px;
            font-weight: bold;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        th {
            background-color: var(--up-maroon);
            color: #FFFFFF;
            text-align: left;
            padding: 0.9rem;
            font-family: 'Palatino Linotype', serif;
            letter-spacing: 0.5px;
        }

        td {
            padding: 0.9rem;
            border-bottom: 1px solid #E5E7EB;
        }

        tr:hover { background-color: #FDFBF7; }

        /* Badges */
        .badge {
            padding: 0.3rem 0.7rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-active { background-color: var(--forest-green); color: #FFFFFF; }
        .badge-inactive { background-color: var(--gold-yellow); color: var(--text-dark); }

        /* Forms */
        .form-group { margin-bottom: 1.2rem; }
        label {
            display: block;
            font-weight: bold;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }
        input[type="text"], input[type="email"], select {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid #CCCCCC;
            border-radius: 5px;
            font-family: 'Optima', sans-serif;
            font-size: 1rem;
        }
        input:focus, select:focus {
            outline: none;
            border-color: var(--forest-green);
        }
        .error-text { color: var(--up-maroon); font-size: 0.85rem; margin-top: 0.3rem; }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>University User Directory</h1>
        <a href="{{ route('users.index') }}" class="btn btn-gold">Directory Home</a>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
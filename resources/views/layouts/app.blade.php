<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Listings</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f6f8; color: #222; }
        nav { background: #1f2937; color: white; padding: 12px 20px; }
        nav .inner { max-width: 1100px; margin: auto; display: flex; align-items: center; gap: 16px; }
        nav a { color: white; text-decoration: none; }
        nav .brand { font-weight: bold; margin-right: auto; }
        button, .button { border: 0; border-radius: 4px; padding: 9px 14px; background: #2563eb; color: white; text-decoration: none; cursor: pointer; }
        .container { max-width: 1100px; margin: 20px auto; padding: 0 16px; }
        .card { background: white; border: 1px solid #ddd; border-radius: 6px; padding: 16px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        .property img { width: 100%; height: 180px; object-fit: cover; border-radius: 4px; }
        .property h3 { margin-bottom: 6px; }
        .property p { margin: 6px 0; }
        .actions { display: flex; gap: 8px; margin-top: 12px; }
        .danger { background: #b91c1c; }
        .success { background: #dcfce7; border: 1px solid #86efac; padding: 10px; margin-bottom: 14px; }
        .errors { background: #fee2e2; border: 1px solid #fca5a5; padding: 10px; margin-bottom: 14px; }
        .errors ul { margin: 0; padding-left: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 9px; margin-top: 5px; border: 1px solid #bbb; border-radius: 4px; }
        textarea { min-height: 100px; }
        form.inline { display: inline; }
        .auth-card { max-width: 420px; margin: 50px auto; }
    </style>
</head>
<body>
    @auth
        <nav>
            <div class="inner">
                <a class="brand" href="{{ route('properties.index') }}">Real Estate</a>
                <a href="{{ route('properties.index') }}">All Listings</a>
                <a href="{{ route('properties.mine') }}">My Listings</a>
                <a class="button" href="{{ route('properties.create') }}">Add Property</a>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="danger">Logout</button>
                </form>
            </div>
        </nav>
    @endauth

    <main class="container">
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>

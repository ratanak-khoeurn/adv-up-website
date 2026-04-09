<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; margin:0; padding:0; }
        .container { max-width: 900px; margin: 50px auto; background:#fff; padding:25px; border-radius:12px; text-align:center; }
        a.logout-btn { display:inline-block; margin-top:20px; padding:10px 20px; background:#ef4444; color:#fff; border-radius:25px; text-decoration:none; font-weight:bold; transition:0.3s; }
        a.logout-btn:hover { background:#b91c1c; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, {{ Auth::user()->name }}</h1>
        <p>You are logged in!</p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</body>
</html>

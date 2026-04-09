<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .forgot-container {
            background: #fff;
            padding: 35px;
            width: 360px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 14px;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            border: none;
            background: #4f46e5;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        button:disabled {
            background: #a5b4fc;
            cursor: not-allowed;
        }

        .success {
            color: #065f46;
            background: #d1fae5;
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .error {
            color: #b91c1c;
            background: #fee2e2;
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
        }

        a {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #4f46e5;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="forgot-container">
        <form method="POST" action="{{ route('password.email') }}" onsubmit="disableBtn()">
            @csrf

            <h2>Forgot Password</h2>

            <input type="email" name="email" placeholder="Enter your email" required>

            <button type="submit" id="btn">Send Reset Link</button>

            @if (session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <a href="{{ route('login') }}">Back to Login</a>
        </form>
    </div>

    <script>
        function disableBtn() {
            const btn = document.getElementById('btn');
            btn.disabled = true;
            btn.innerText = 'Sending...';
        }
    </script>

</body>

</html>

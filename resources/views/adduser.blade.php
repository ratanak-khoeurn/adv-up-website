<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .form-container {
            width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
        }
        input{
            display: flex;
            border-radius: 20px;
            margin: 20px;
            padding: 10px;
            justify-content: center;
            width: 85%;
        }
        button {
            display: flex;
            border-radius: 20px;
            justify-content: center;
            padding: 10px;
            margin-top: 10px;
            width: 90%;
            margin: 20px;
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add User</h2>
    <form action="/list-user" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="tel" name="phone" placeholder="Phone Number">
        <button type="submit">Add User</button>
    </form>
</div>

</body>
</html>

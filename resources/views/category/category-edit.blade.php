<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Category</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        h3 {
            text-align: center;
            margin-top: 40px;
            color: #333;
        }

        .form-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 400px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            border: 1px solid #ddd;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        label {
            font-weight: 600;
            color: #555;
        }

        input {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ccc;
            font-size: 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }

        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        button {
            border-radius: 10px;
            padding: 12px;
            flex: 1;
            background: #4f46e5;
            color: #fff;
            font-size: 15px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        button:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        a.cancel-btn {
            flex: 1;
            text-align: center;
            padding: 12px;
            background: #ef4444;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            transition: background 0.3s, transform 0.2s;
        }

        a.cancel-btn:hover {
            background: #b91c1c;
            transform: translateY(-2px);
        }

        @media (max-width: 500px) {
            .form-container {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <h3>Update Category</h3>

    <form action="/category/update/{{ $category->id }}" method="POST" class="form-container">
        @csrf

        <label>Category Name</label>
        <input type="text" name="name" value="{{ $category->name }}" required>

        <label>Description</label>
        <input type="text" name="description" value="{{ $category->description }}" required>

        <div class="buttons">
            <a href="/categories" class="cancel-btn">Cancel</a>
            <button type="submit">Update</button>
        </div>
    </form>

</body>

</html>

    <style>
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
            margin: 80px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        label {
            font-weight: 600;
            color: #555;
        }

        input {
            border-radius: 8px;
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

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        button,
        .cancel-btn {
            flex: 1;
            border-radius: 10px;
            padding: 12px;
            font-size: 15px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        button {
            background: #4f46e5;
            color: #fff;
        }

        button:hover {
            background: #4338ca;
            transform: translateY(-2px);
        }

        button:active {
            transform: translateY(0);
        }

        .cancel-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            background: #e5e7eb;
            color: #111;
        }

        .cancel-btn:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }

        .cancel-btn:active {
            transform: translateY(0);
        }
    </style>
    @extends('master')
    @section('title', 'team')
    @section('contents')

    
    <form action="/addCategory" class="form-container" method="POST">
        <h3>Add Category</h3>
            @csrf

            <label>Category Name</label>
            <input type="text" name="name" placeholder="Category Name" required>

            <label>Description</label>
            <input type="text" name="description" placeholder="Description" required>

            <div class="button-group">
                <a href="/categories" class="cancel-btn">Cancel</a>
                <button type="submit">Add Category</button>
            </div>
        </form>

    @endsection

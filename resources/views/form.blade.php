<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        form {
            background: #fff;
            padding: 20px 25px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            width: 320px;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #333;
        }

        div {
            margin-bottom: 12px;
        }

        label {
            display: block;
            margin-bottom: 4px;
            font-size: 14px;
            color: #333;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        p {
            background: #d4edda;
            color: #155724;
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .error {
            font-size: 12px;
            color: #d9534f;
        }
    </style>
</head>

<body>
    <form action="" method="POST">
        <h2>Contact Form</h2>
        @csrf
        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        <div>
            <label for="">Name</label>
            <input type="text" name="name">
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="">Email</label>
            <input type="text" name="email">
            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="">Message</label>
            <textarea name="message" cols="30" rows="5"></textarea>
            @error('message')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Create Form</button>
    </form>
</body>

</html>

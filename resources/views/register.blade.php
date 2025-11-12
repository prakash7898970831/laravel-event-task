<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px;
            margin: 0;
        }

        .container {
            background: #fff;
            width: 100%;
            max-width: 480px;
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            animation: fadeIn 0.6s ease;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        .alert {
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }

        .alert-danger {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 14px;
            color: #333;
            margin-bottom: 4px;
            font-weight: 500;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="file"],
        input[type="date"],
        select,
        textarea {
            padding: 10px;
            margin-bottom: 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s ease;
            width: 100%;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #6a11cb;
            outline: none;
            box-shadow: 0 0 5px rgba(106, 17, 203, 0.3);
        }

        textarea {
            resize: none;
            height: 70px;
        }

        button {
            padding: 12px;
            background-color: #6a11cb;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #2575fc;
        }

        @media (max-width: 500px) {
            .container {
                padding: 25px 15px;
            }

            input, textarea, button {
                font-size: 13px;
            }

            h2 {
                font-size: 20px;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register New User</h2>

        {{-- Flash and Validation Messages --}}
        @if (session('success'))
            <div class="alert alert-success" id="flash-message">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" id="flash-message">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" id="flash-message">
                <ul style="margin:0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Registration Form --}}
        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Enter your name">

            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Enter your email">

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter your password">

            <label for="password_confirmation">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Re-enter password">

            <label for="dob">Date of Birth</label>
            <input type="date" name="dob" id="dob" value="{{ old('dob') }}">

            <label for="gender">Gender</label>
            <select name="gender" id="gender">
                <option value="">Select gender</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
            </select>

            <label for="phone">Phone Number</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Enter phone number">

            <label for="address">Address</label>
            <input type="text" name="address" id="address" value="{{ old('address') }}" placeholder="Enter address">

            <label for="city">City</label>
            <input type="text" name="city" id="city" value="{{ old('city') }}" placeholder="Enter city">

            <label for="state">State</label>
            <input type="text" name="state" id="state" value="{{ old('state') }}" placeholder="Enter state">

            <label for="country">Country</label>
            <input type="text" name="country" id="country" value="{{ old('country') }}" placeholder="Enter country">

            <label for="postal_code">Postal Code</label>
            <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code') }}" placeholder="6-digit postal code">

            <label for="image">Profile Image</label>
            <input type="file" name="image" id="image">

            <button type="submit">Register</button>
        </form>
    </div>

    <script>
        // Auto-hide flash messages after 10 seconds
        setTimeout(() => {
            const flash = document.getElementById('flash-message');
            if (flash) {
                flash.style.transition = "opacity 0.8s ease";
                flash.style.opacity = "0";
                setTimeout(() => flash.remove(), 800);
            }
        }, 10000);
    </script>
</body>
</html>

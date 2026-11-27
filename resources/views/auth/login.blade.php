<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css">
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
    <title>Login</title>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="logo">
            <img src="{{ asset('images/logo_wu_1.png') }}" alt="Western University logo">
        </div>

        <div class="content">
            <h1>Login Form</h1>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}"
                       placeholder="Please enter your username" required autofocus>

                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Please enter your password" required>
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Show password">
                        <i class="fa-regular fa-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>

                <input type="checkbox" id="checked" name="remember" value="1"> Remember Me

                <button class="login-btn" type="submit">Login</button>

                @error('username')
                    <p id="message" style="color:#d92d20">{{ $message }}</p>
                @enderror

            </form>
        </div>
    </div>
</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    togglePassword.addEventListener('click', function () {
        // Toggle the input type between password and text
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        // Toggle the eye icon
        togglePasswordIcon.classList.toggle('fa-eye');
        togglePasswordIcon.classList.toggle('fa-eye-slash');

        // Update the accessible label
        togglePassword.setAttribute('aria-label', type === 'password' ? 'Show password' : 'Hide password');
    });
</script>
</body>
</html>

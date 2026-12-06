<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Laundry Management System</title>
    @vite(['resources/css/laundry.css', 'resources/js/laundry.js'])
</head>
<body>
<main class="auth">
    <div class="card">
        <div class="brand">
            <span class="brand-mark"><x-icon name="waves" :size="20" /></span>
            <span class="brand-name">Laundry<small>Management System</small></span>
        </div>
        <form method="POST" action="{{ route('login.store') }}" data-submit-loading>
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') invalid @enderror" placeholder="admin@laundry.test" required autofocus>
                @error('email')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" type="password" name="password" class="input @error('password') invalid @enderror" placeholder="••••••••" required>
                @error('password')<p class="error">{{ $message }}</p>@enderror
            </div>
            <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="remember"> Ingat saya</label>
            <button class="btn btn-primary" type="submit">Masuk</button>
        </form>
    </div>
</main>
</body>
</html>

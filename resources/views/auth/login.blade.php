<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - FraudGuard</title>
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/login_page_style.css') }}">
</head>
<body>

  <main class="login-container">
    <div class="glass-card login-card">

      <div class="logo-container">
        <div class="login-logo">
          <span class="material-symbols-outlined neon-text-glow">shield_locked</span>
          FraudGuard
        </div>
      </div>

      <div class="login-header">
        <h2>Welcome Back</h2>
        <p>Sign in to access the Expert System</p>
      </div>

      @if($errors->any())
        <div style="background:rgba(255,180,171,0.1);border:1px solid var(--error);border-radius:var(--border-radius-lg);padding:12px 16px;margin-bottom:16px;color:var(--error);font-size:14px;">
          {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('login.post') }}" method="POST" class="login-form">
        @csrf
        <div class="form-group">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-input"
                 placeholder="Enter your email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-input"
                 placeholder="Enter your password" required>
        </div>

        <button type="submit" class="primary-button primary-button-glow login-button">
          Login
          <span class="material-symbols-outlined">login</span>
        </button>
      </form>

      <p style="text-align:center;margin-top:20px;font-size:14px;color:rgba(255,255,255,0.45);">
        Don't have an account?
        <a href="{{ route('register') }}" style="color:var(--primary);text-decoration:none;font-weight:500;">Register</a>
      </p>

    </div>
  </main>

</body>
</html>

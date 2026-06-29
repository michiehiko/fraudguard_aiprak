<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - FraudGuard</title>
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/login_page_style.css') }}">
  <style>
    .register-card { max-width: 520px; }

    .register-card .glass-card .material-symbols-outlined {
      font-size: 20px; color: inherit; margin-bottom: 0;
    }
    .register-card .login-logo .material-symbols-outlined {
      font-size: 36px; color: var(--primary);
    }
    .register-card .login-button .material-symbols-outlined {
      font-size: 20px; color: inherit;
    }

    .register-card:hover { transform: none; }

    .role-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .role-option { display: none; }

    .role-label {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      padding: 14px 12px;
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: var(--border-radius-lg);
      cursor: pointer;
      transition: all 0.2s ease;
      text-align: center;
      background: rgba(255,255,255,0.02);
    }

    .role-label:hover {
      border-color: rgba(208,188,255,0.3);
      background: rgba(208,188,255,0.04);
    }

    .role-option:checked + .role-label {
      border-color: var(--primary);
      background: rgba(208,188,255,0.1);
      box-shadow: 0 0 0 3px rgba(208,188,255,0.08);
    }

    .role-label .material-symbols-outlined {
      font-size: 28px !important;
      display: block;
      color: rgba(255,255,255,0.4);
    }

    .role-option:checked + .role-label .material-symbols-outlined {
      color: var(--primary);
    }

    .role-label-name {
      font-size: 13px;
      font-weight: 600;
      color: rgba(255,255,255,0.7);
    }

    .role-option:checked + .role-label .role-label-name {
      color: var(--primary);
    }

    .role-label-desc {
      font-size: 11px;
      color: rgba(255,255,255,0.35);
      line-height: 1.4;
    }

    .password-wrap {
      position: relative;
    }

    .password-wrap .form-input {
      padding-right: 44px;
    }

    .pw-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: rgba(255,255,255,0.35);
      cursor: pointer;
      padding: 0;
      display: flex;
      align-items: center;
      transition: color 0.2s;
    }

    .pw-toggle:hover { color: rgba(255,255,255,0.7); }

    .pw-toggle .material-symbols-outlined {
      font-size: 18px !important;
      margin-bottom: 0 !important;
    }

    .divider-link {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: rgba(255,255,255,0.45);
    }

    .divider-link a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 500;
    }

    .divider-link a:hover { text-decoration: underline; }
  </style>
</head>
<body>

  <main class="login-container">
    <div class="glass-card login-card register-card">

      <div class="logo-container">
        <div class="login-logo">
          <span class="material-symbols-outlined neon-text-glow">shield_locked</span>
          FraudGuard
        </div>
      </div>

      <div class="login-header">
        <h2>Create Account</h2>
        <p>Join the fraud detection expert system</p>
      </div>

      @if($errors->any())
        <div style="background:rgba(255,180,171,0.1);border:1px solid var(--error);border-radius:var(--border-radius-lg);padding:12px 16px;margin-bottom:20px;color:var(--error);font-size:14px;">
          <ul style="margin:0;padding-left:16px;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('register.post') }}" method="POST" class="login-form">
        @csrf

        <div class="form-group">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" id="name" name="name" class="form-input"
                 placeholder="Enter your full name" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="form-group">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" id="email" name="email" class="form-input"
                 placeholder="Enter your email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
          <label class="form-label">Role</label>
          <div class="role-grid">
            <div>
              <input type="radio" name="role" id="role-analyst" value="analyst" class="role-option"
                     {{ old('role', 'analyst') === 'analyst' ? 'checked' : '' }}>
              <label for="role-analyst" class="role-label">
                <span class="material-symbols-outlined">analytics</span>
                <span class="role-label-name">Analyst</span>
                <span class="role-label-desc">Investigate transactions &amp; manage cases</span>
              </label>
            </div>
            <div>
              <input type="radio" name="role" id="role-expert" value="expert" class="role-option"
                     {{ old('role') === 'expert' ? 'checked' : '' }}>
              <label for="role-expert" class="role-label">
                <span class="material-symbols-outlined">psychology</span>
                <span class="role-label-name">Expert</span>
                <span class="role-label-desc">Manage knowledge base &amp; inference rules</span>
              </label>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <div class="password-wrap">
            <input type="password" id="password" name="password" class="form-input"
                   placeholder="At least 8 characters" required>
            <button type="button" class="pw-toggle" onclick="togglePw('password','pw-eye-1')">
              <span class="material-symbols-outlined" id="pw-eye-1">visibility</span>
            </button>
          </div>
        </div>

        <div class="form-group">
          <label for="password_confirmation" class="form-label">Confirm Password</label>
          <div class="password-wrap">
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-input" placeholder="Repeat your password" required>
            <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation','pw-eye-2')">
              <span class="material-symbols-outlined" id="pw-eye-2">visibility</span>
            </button>
          </div>
        </div>

        <button type="submit" class="primary-button primary-button-glow login-button">
          Create Account
          <span class="material-symbols-outlined">person_add</span>
        </button>
      </form>

      <p class="divider-link">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
      </p>

    </div>
  </main>

  <script>
    function togglePw(fieldId, iconId) {
      const input = document.getElementById(fieldId);
      const icon  = document.getElementById(iconId);
      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      icon.textContent = isHidden ? 'visibility_off' : 'visibility';
    }
  </script>

</body>
</html>

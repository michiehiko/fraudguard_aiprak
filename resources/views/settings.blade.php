@extends('layouts.app')
@section('title', 'Settings')
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/settings_style.css') }}">
@endsection

@section('content')
<div class="settings-page">
  <header class="page-header">
    <div>
      <h1 class="page-title">Settings</h1>
      <p class="page-subtitle">Manage your profile, security, and user accounts.</p>
    </div>
  </header>

  @if(session('success'))
    <div class="alert alert-success">
      <span class="material-symbols-outlined alert-icon">check_circle</span>
      <span>{{ session('success') }}</span>
    </div>
  @endif
  @if($errors->any())
    <div class="alert alert-error">
      <span class="material-symbols-outlined alert-icon">error</span>
      <ul class="alert-list">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <nav class="settings-tabs" role="tablist">
    <button class="tab-btn active" data-tab="profile" role="tab">
      <span class="material-symbols-outlined tab-icon">person</span>
      My Profile
    </button>
    <button class="tab-btn" data-tab="security" role="tab">
      <span class="material-symbols-outlined tab-icon">lock</span>
      Security
    </button>
    @if(auth()->user()->isAdmin())
    <button class="tab-btn" data-tab="users" role="tab">
      <span class="material-symbols-outlined tab-icon">group</span>
      User Management
    </button>
    @endif
  </nav>

  <div class="tab-panel active" id="tab-profile">
    <div class="glass-card profile-card">
      <div class="profile-avatar-block">
        <div class="profile-avatar avatar-{{ auth()->user()->role }}">
          {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
        <div class="profile-meta">
          <span class="profile-name">{{ auth()->user()->name }}</span>
          <span class="role-badge role-{{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
        </div>
      </div>

      <div class="divider"></div>

      <form action="{{ route('settings.profile') }}" method="POST">
        @csrf
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label" for="name">
              <span class="material-symbols-outlined label-icon">badge</span> Full Name
            </label>
            <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="email">
              <span class="material-symbols-outlined label-icon">mail</span> Email Address
            </label>
            <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">
              <span class="material-symbols-outlined label-icon">shield_person</span> Role
            </label>
            <input type="text" class="form-input form-input-disabled" value="{{ ucfirst($user->role) }}" disabled>
          </div>
          <div class="form-group">
            <label class="form-label">
              <span class="material-symbols-outlined label-icon">schedule</span> Last Login
            </label>
            <input type="text" class="form-input form-input-disabled" value="{{ $user->last_login_at?->format('Y-m-d H:i') ?? 'Never' }}" disabled>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="primary-button primary-button-glow">
            <span class="material-symbols-outlined">save</span> Save Profile
          </button>
        </div>
      </form>
    </div>
  </div>

  <div class="tab-panel" id="tab-security">
    <div class="glass-card">
      <div class="card-section-header">
        <span class="material-symbols-outlined card-section-icon">key</span>
        <div>
          <h3 class="card-section-title">Change Password</h3>
          <p class="card-section-desc">Choose a strong password to keep your account secure.</p>
        </div>
      </div>

      <div class="divider"></div>

      <form action="{{ route('settings.password') }}" method="POST">
        @csrf
        <div class="form-grid form-grid-single">
          <div class="form-group">
            <label class="form-label" for="current_password">
              <span class="material-symbols-outlined label-icon">lock</span> Current Password
            </label>
            <div class="input-wrapper">
              <input type="password" id="current_password" name="current_password" class="form-input input-with-toggle" required>
              <button type="button" class="password-toggle" onclick="togglePassword('current_password', this)" tabindex="-1">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="password">
              <span class="material-symbols-outlined label-icon">lock_reset</span> New Password
            </label>
            <div class="input-wrapper">
              <input type="password" id="password" name="password" class="form-input input-with-toggle" required>
              <button type="button" class="password-toggle" onclick="togglePassword('password', this)" tabindex="-1">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="password_confirmation">
              <span class="material-symbols-outlined label-icon">check_circle</span> Confirm New Password
            </label>
            <div class="input-wrapper">
              <input type="password" id="password_confirmation" name="password_confirmation" class="form-input input-with-toggle" required>
              <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" tabindex="-1">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="primary-button primary-button-glow">
            <span class="material-symbols-outlined">key</span> Update Password
          </button>
        </div>
      </form>
    </div>

    <div class="glass-card security-info-card">
      <div class="security-tip">
        <span class="material-symbols-outlined security-tip-icon">info</span>
        <div>
          <strong>Password requirements:</strong> at least 8 characters, mix of letters and numbers recommended.
        </div>
      </div>
    </div>
  </div>

  @if(auth()->user()->isAdmin())
  <div class="tab-panel" id="tab-users">

    <div class="glass-card user-table-card">
      <div class="table-header-row">
        <div class="card-section-header no-margin">
          <span class="material-symbols-outlined card-section-icon">manage_accounts</span>
          <div>
            <h3 class="card-section-title">All Users</h3>
            <p class="card-section-desc">{{ $allUsers->count() }} user{{ $allUsers->count() !== 1 ? 's' : '' }} registered</p>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table class="user-table">
          <thead>
            <tr>
              <th>User</th>
              <th>Role</th>
              <th>Last Login</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($allUsers as $u)
            <tr class="{{ !$u->is_active ? 'row-inactive' : '' }}">
              <td>
                <div class="user-info-cell">
                  <div class="user-avatar avatar-{{ $u->role }}">
                    {{ strtoupper(substr($u->name, 0, 2)) }}
                  </div>
                  <div class="user-details">
                    <span class="user-name">{{ $u->name }}</span>
                    <span class="user-email">{{ $u->email }}</span>
                  </div>
                </div>
              </td>
              <td>
                <form method="POST" action="{{ route('settings.update-user', $u) }}">
                  @csrf @method('PUT')
                  <input type="hidden" name="name"      value="{{ $u->name }}">
                  <input type="hidden" name="email"     value="{{ $u->email }}">
                  <input type="hidden" name="is_active" value="{{ (int)$u->is_active }}">
                  <select name="role" class="role-select" onchange="this.form.submit()">
                    <option value="admin"   {{ $u->role==='admin'   ? 'selected':'' }}>Admin</option>
                    <option value="expert"  {{ $u->role==='expert'  ? 'selected':'' }}>Expert</option>
                    <option value="analyst" {{ $u->role==='analyst' ? 'selected':'' }}>Analyst</option>
                  </select>
                </form>
              </td>
              <td class="text-muted-small">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
              <td>
                @if($u->is_active)
                  <div class="status-indicator status-active">
                    <div class="status-pip-pulse"></div>
                    Active
                  </div>
                @else
                  <div class="status-indicator status-inactive">
                    <span class="status-dot-off"></span>
                    Inactive
                  </div>
                @endif
              </td>
              <td>
                <form method="POST" action="{{ route('settings.update-user', $u) }}" style="display:inline;">
                  @csrf @method('PUT')
                  <input type="hidden" name="name"      value="{{ $u->name }}">
                  <input type="hidden" name="email"     value="{{ $u->email }}">
                  <input type="hidden" name="role"      value="{{ $u->role }}">
                  <input type="hidden" name="is_active" value="{{ $u->is_active ? '0' : '1' }}">
                  <button type="submit"
                    class="btn-icon-small {{ $u->is_active ? 'btn-deactivate' : 'btn-activate' }}"
                    title="{{ $u->is_active ? 'Deactivate user' : 'Activate user' }}">
                    <span class="material-symbols-outlined">{{ $u->is_active ? 'person_off' : 'person' }}</span>
                    <span class="btn-label">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</span>
                  </button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="glass-card">
      <div class="card-section-header">
        <span class="material-symbols-outlined card-section-icon accent-green">person_add</span>
        <div>
          <h3 class="card-section-title">Add New User</h3>
          <p class="card-section-desc">Create a new account and assign a system role.</p>
        </div>
      </div>

      <div class="divider"></div>

      <form action="{{ route('settings.create-user') }}" method="POST">
        @csrf
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label" for="new_name">
              <span class="material-symbols-outlined label-icon">badge</span> Full Name
            </label>
            <input type="text" id="new_name" name="name" class="form-input" placeholder="e.g. Jane Doe" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="new_email">
              <span class="material-symbols-outlined label-icon">mail</span> Email Address
            </label>
            <input type="email" id="new_email" name="email" class="form-input" placeholder="e.g. jane@company.com" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="new_password">
              <span class="material-symbols-outlined label-icon">lock</span> Password
            </label>
            <div class="input-wrapper">
              <input type="password" id="new_password" name="password" class="form-input input-with-toggle" placeholder="Min. 8 characters" required>
              <button type="button" class="password-toggle" onclick="togglePassword('new_password', this)" tabindex="-1">
                <span class="material-symbols-outlined">visibility</span>
              </button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="new_role">
              <span class="material-symbols-outlined label-icon">shield_person</span> Role
            </label>
            <select id="new_role" name="role" class="form-input form-select">
              <option value="analyst">Analyst</option>
              <option value="expert">Expert</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="primary-button primary-button-glow btn-accent-green">
            <span class="material-symbols-outlined">person_add</span> Create User
          </button>
        </div>
      </form>
    </div>
  </div>
  @endif

</div>
@endsection

@section('scripts')
<script>
  // Tab switching
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
      btn.classList.add('active');
      document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
    });
  });

  // Restore active tab from URL hash or after form submit
  const hash = window.location.hash.replace('#', '');
  if (hash) {
    const target = document.querySelector(`[data-tab="${hash}"]`);
    if (target) target.click();
  }

  // Password visibility toggle
  function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('.material-symbols-outlined');
    if (input.type === 'password') {
      input.type = 'text';
      icon.textContent = 'visibility_off';
    } else {
      input.type = 'password';
      icon.textContent = 'visibility';
    }
  }
</script>
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'FraudGuard') - FraudGuard</title>
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
  @yield('styles')
</head>
<body>

  <div class="app-layout">

    <aside class="sidebar">
      <a href="{{ route('dashboard') }}" class="sidebar-logo">
        <span class="material-symbols-outlined" style="color:var(--primary);font-size:28px;margin-bottom:0;">shield_locked</span>
        FraudGuard
      </a>

      <nav class="sidebar-nav">
        <span class="sidebar-nav-label">Navigation</span>

        <a href="{{ route('dashboard') }}"
           class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
          <span class="material-symbols-outlined">dashboard</span>
          Dashboard
        </a>

        @if(in_array(auth()->user()->role, ['admin','analyst']))
        <a href="{{ route('transactions.create') }}"
           class="nav-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
          <span class="material-symbols-outlined">receipt_long</span>
          Transaction Sim
        </a>
        <a href="{{ route('fraud-analysis.index') }}"
           class="nav-item {{ request()->routeIs('fraud-analysis.*') || (!auth()->user()->isAdmin() && request()->routeIs('fraud-cases.*')) ? 'active' : '' }}">
          <span class="material-symbols-outlined">analytics</span>
          Fraud Analysis
        </a>
        @endif

        @if(auth()->user()->isAdmin())
        <a href="{{ route('fraud-cases.index') }}"
           class="nav-item {{ request()->routeIs('fraud-cases.*') ? 'active' : '' }}">
          <span class="material-symbols-outlined">gavel</span>
          Fraud Cases
        </a>
        @endif

        @if(in_array(auth()->user()->role, ['admin','expert']))
        <a href="{{ route('knowledge-base.index') }}"
           class="nav-item {{ request()->routeIs('knowledge-base.*') ? 'active' : '' }}">
          <span class="material-symbols-outlined">database</span>
          Knowledge Base
        </a>
        @endif

        @if(in_array(auth()->user()->role, ['admin','analyst']))
        <a href="{{ route('reports.index') }}"
           class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
          <span class="material-symbols-outlined">description</span>
          Reports
        </a>
        @endif

        @if(auth()->user()->role === 'admin')
        <a href="{{ route('audit-logs.index') }}"
           class="nav-item {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
          <span class="material-symbols-outlined">manage_search</span>
          Audit Logs
        </a>
        @endif

        <span class="sidebar-nav-label" style="margin-top:8px;">Account</span>

        <a href="{{ route('settings.index') }}"
           class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
          <span class="material-symbols-outlined">settings</span>
          Settings
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="sidebar-user-info">
          <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:13px;font-weight:600;color:var(--secondary);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
              {{ auth()->user()->name }}
            </div>
            <div style="font-size:11px;color:rgba(255,255,255,0.4);">{{ ucfirst(auth()->user()->role) }}</div>
          </div>
          <form method="POST" action="{{ route('logout') }}" style="flex-shrink:0;">
            @csrf
            <button type="submit" class="logout-btn" title="Logout">
              <span class="material-symbols-outlined">logout</span>
            </button>
          </form>
        </div>
      </div>
    </aside>

    <div class="main-content">
      @yield('content')
    </div>

  </div>

  @yield('scripts')
</body>
</html>

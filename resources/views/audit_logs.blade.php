@extends('layouts.app')
@section('title', 'Audit Logs')
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/audit_logs_style.css') }}">
@endsection

@section('content')
  <header class="page-header">
    <div>
      <h1 class="page-title">System Audit Logs</h1>
      <p class="page-subtitle">Track and monitor all user activities and system changes.</p>
    </div>
  </header>

  <form method="GET" action="{{ route('audit-logs.index') }}" style="margin-bottom:16px;display:flex;gap:12px;flex-wrap:wrap;">
    <input type="text"  name="action"  class="form-input" placeholder="Filter by action…" value="{{ request('action') }}"  style="flex:1;min-width:160px;">
    <input type="date"  name="date"    class="form-input" value="{{ request('date') }}"    style="min-width:160px;">
    <button type="submit" class="primary-button primary-button-glow" style="white-space:nowrap;">
      <span class="material-symbols-outlined">search</span> Filter
    </button>
    <a href="{{ route('audit-logs.index') }}" class="btn-outline" style="display:inline-flex;align-items:center;padding:8px 16px;border-radius:var(--border-radius-default);">Clear</a>
  </form>

  <div class="glass-card audit-table-card">
    <div class="audit-table-wrapper">
      <table class="audit-table">
        <thead>
          <tr>
            <th>Timestamp</th>
            <th>User</th>
            <th>Role</th>
            <th>Action</th>
            <th>Description</th>
            <th>IP Address</th>
          </tr>
        </thead>
        <tbody>
          @forelse($logs as $log)
          <tr>
            <td class="col-timestamp">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
            <td>{{ $log->user->name ?? 'System' }}</td>
            <td>
              @if($log->user)
                <span class="col-role {{ $log->user->role }}">{{ ucfirst($log->user->role) }}</span>
              @else
                <span class="col-role">—</span>
              @endif
            </td>
            <td>
              @php $type = str_contains($log->action,'creat') ? 'create' : (str_contains($log->action,'delet') ? 'delete' : 'update'); @endphp
              <span class="col-action {{ $type }}">{{ $log->action }}</span>
            </td>
            <td>{{ $log->description }}</td>
            <td class="col-ip">{{ $log->ip_address }}</td>
          </tr>
          @empty
          <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--surface-variant);">No audit logs yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="padding:16px;">{{ $logs->links() }}</div>
  </div>
@endsection

@extends('layouts.app')
@section('title', 'Dashboard')
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/dashboard_style.css') }}">
@endsection

@section('content')
  <header class="dashboard-header">
    <div>
      <h2>Dashboard Overview</h2>
    </div>
    <div class="user-profile">
      <span class="material-symbols-outlined">account_circle</span>
      <div class="user-info">
        <span class="user-name">{{ auth()->user()->name }}</span>
      </div>
      <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
    </div>
  </header>

  <main>
    @if(session('success'))
      <div style="background:rgba(169,249,0,0.1);border:1px solid var(--secondary-fixed);border-radius:var(--border-radius-lg);padding:12px 16px;margin-bottom:16px;color:var(--secondary-fixed);font-size:14px;">
        {{ session('success') }}
      </div>
    @endif

    <section class="kpi-grid">
      <div class="glass-card kpi-card">
        <div class="kpi-card-header">
          <span>Total Analyzed</span>
          <div class="kpi-icon primary"><span class="material-symbols-outlined">analytics</span></div>
        </div>
        <div class="kpi-value">{{ number_format($stats['total']) }}</div>
      </div>

      <div class="glass-card kpi-card">
        <div class="kpi-card-header">
          <span>Normal</span>
          <div class="kpi-icon success"><span class="material-symbols-outlined">check_circle</span></div>
        </div>
        <div class="kpi-value">{{ number_format($stats['normal']) }}</div>
        <div class="kpi-trend up">
          <span class="material-symbols-outlined">trending_up</span>
          {{ $stats['total'] > 0 ? round($stats['normal'] / $stats['total'] * 100, 1) : 0 }}% of total
        </div>
      </div>

      <div class="glass-card kpi-card">
        <div class="kpi-card-header">
          <span>Suspicious</span>
          <div class="kpi-icon warning"><span class="material-symbols-outlined">warning</span></div>
        </div>
        <div class="kpi-value">{{ number_format($stats['suspicious']) }}</div>
      </div>

      <div class="glass-card kpi-card">
        <div class="kpi-card-header">
          <span>Confirmed Fraud</span>
          <div class="kpi-icon danger"><span class="material-symbols-outlined">gpp_bad</span></div>
        </div>
        <div class="kpi-value">{{ number_format($stats['fraud']) }}</div>
      </div>
    </section>

    <section class="alerts-section">
      <div class="alerts-header">
        <h2>Recent High-Risk Alerts</h2>
        <a href="{{ route('fraud-cases.index') }}" class="primary-button primary-button-glow view-all-btn">
          View All Cases
          <span class="material-symbols-outlined">arrow_forward</span>
        </a>
      </div>

      <div class="glass-card">
        <div class="table-container">
          <table class="data-table">
            <thead>
              <tr>
                <th>Case #</th>
                <th>Amount</th>
                <th>Type</th>
                <th>Confidence</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentCases as $case)
              <tr>
                <td class="tx-id">{{ $case->case_number }}</td>
                <td class="amount">${{ number_format($case->transaction->amount, 2) }}</td>
                <td>{{ ucfirst($case->transaction->transaction_type) }}</td>
                <td class="{{ $case->transaction->confidence_score >= 80 ? 'risk-high' : 'risk-medium' }}">
                  {{ $case->transaction->confidence_score }}%
                </td>
                <td>
                  @if($case->status === 'new_alert')
                    <div class="status-badge new"><div class="status-pip-pulse"></div>New Alert</div>
                  @elseif($case->status === 'under_review')
                    <div class="status-badge review">Under Review</div>
                  @elseif($case->status === 'verified_fraud')
                    <div class="status-badge fraud">Verified Fraud</div>
                  @elseif($case->status === 'false_positive')
                    <div class="status-badge normal">False Positive</div>
                  @else
                    <div class="status-badge">{{ $case->status_label }}</div>
                  @endif
                </td>
                <td><a href="{{ route('fraud-cases.show', $case) }}" class="action-link">Review</a></td>
              </tr>
              @empty
              <tr><td colspan="6" style="text-align:center;color:var(--surface-variant);padding:32px;">No alerts yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>
@endsection

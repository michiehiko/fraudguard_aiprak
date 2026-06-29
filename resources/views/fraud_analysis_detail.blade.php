@extends('layouts.app')
@section('title', 'Analysis Report')
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/fraud_analysis_style.css') }}">
@endsection

@section('content')

  <div class="analysis-header">
    <div class="tx-meta">
      <a href="{{ route('fraud-analysis.index') }}"
         style="display:inline-flex;align-items:center;gap:4px;color:rgba(255,255,255,0.45);text-decoration:none;font-size:13px;margin-bottom:10px;transition:color 0.2s ease;"
         onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='rgba(255,255,255,0.45)'">
        <span class="material-symbols-outlined" style="font-size:16px;margin-bottom:0;">arrow_back</span>
        All Transactions
      </a>
      <h1 class="page-title" style="margin-bottom:6px;">Analysis Report</h1>
      <span class="tx-id-badge">#{{ $transaction->id }}</span>
      <p class="page-subtitle" style="margin-top:6px;">
        Executed on {{ $transaction->analyzed_at?->format('M d, Y — H:i:s') }}
      </p>
    </div>
    <div class="status-banner">
      <span class="status-banner-label">System Conclusion</span>
      <div class="status-banner-result {{ $transaction->status }}">
        {{ strtoupper($transaction->status) }}
      </div>
      @if($transaction->fraudCase)
        <a href="{{ route('fraud-cases.show', $transaction->fraudCase) }}" class="case-link-btn" style="margin-top:12px;">
          <span class="material-symbols-outlined">gavel</span>
          {{ $transaction->fraudCase->case_number }}
          <span class="case-link-status-badge case-link-badge-{{ $transaction->fraudCase->status }}">
            {{ $transaction->fraudCase->status_label }}
          </span>
        </a>
      @endif
    </div>
  </div>

  <div class="glass-card no-hover" style="margin-bottom:16px;">
    <h2 style="margin:0 0 16px;font-size:15px;color:var(--secondary);">Transaction Details</h2>
    <div class="tx-details-grid">
      <div class="tx-detail-item">
        <span class="tx-detail-label">Amount</span>
        <span class="tx-detail-value">${{ number_format($transaction->amount, 2) }}</span>
      </div>
      <div class="tx-detail-item">
        <span class="tx-detail-label">Location</span>
        <span class="tx-detail-value">{{ $transaction->location }}</span>
      </div>
      <div class="tx-detail-item">
        <span class="tx-detail-label">Device ID</span>
        <span class="tx-detail-value" style="font-family:monospace;color:var(--tertiary);">{{ $transaction->device_id }}</span>
      </div>
      <div class="tx-detail-item">
        <span class="tx-detail-label">Time</span>
        <span class="tx-detail-value">{{ $transaction->time_of_transaction }}</span>
      </div>
      <div class="tx-detail-item">
        <span class="tx-detail-label">Account History</span>
        <span class="tx-detail-value">{{ ucfirst($transaction->account_history) }}</span>
      </div>
      <div class="tx-detail-item">
        <span class="tx-detail-label">Type</span>
        <span class="tx-detail-value">{{ ucfirst($transaction->transaction_type) }}</span>
      </div>
    </div>

  </div>

  <div class="glass-card trace-log-container no-hover">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:6px;">
      <h2 class="trace-log-header" style="flex:1;margin:0;">
        <span class="material-symbols-outlined">account_tree</span>
        Explanation Facility (Trace Log)
      </h2>
      <span class="trace-confidence-pill {{ $transaction->status }}">
        {{ $transaction->confidence_score }}% confidence
      </span>
    </div>
    <p class="page-subtitle" style="margin:0 0 0;">
      Backward Chaining Engine reasoning path.
    </p>

    <div class="timeline">

      <div class="timeline-item">
        <div class="timeline-dot info">
          <span class="material-symbols-outlined">flag</span>
        </div>
        <div class="timeline-content">
          <h3 class="hypothesis-title" style="margin-bottom:4px;">Backward Chaining Started</h3>
          <p style="margin:0;font-size:13px;color:rgba(255,255,255,0.5);">
            Engine tests hypotheses in order: <strong style="color:var(--error);">Fraud</strong> →
            <strong style="color:#ffd166;">Suspicious</strong> →
            <strong style="color:var(--secondary-fixed);">Normal</strong>
          </p>
        </div>
      </div>

      @php $prevHypothesis = null; @endphp
      @foreach($transaction->traceLogs->sortBy('order_checked') as $entry)

        @if($entry->hypothesis_tested !== $prevHypothesis)
          <div class="timeline-item">
            <div class="timeline-dot info">
              <span class="material-symbols-outlined">psychology</span>
            </div>
            <div class="timeline-content">
              <h3 class="hypothesis-title" style="margin-bottom:0;">
                Testing Hypothesis: Is his
                <span style="color:var(--primary);font-weight:700;">{{ strtoupper($entry->hypothesis_tested) }}</span>?
              </h3>
            </div>
          </div>
          @php $prevHypothesis = $entry->hypothesis_tested; @endphp
        @endif

        <div class="timeline-item">
          <div class="timeline-dot {{ $entry->rule_matched ? 'success' : 'error' }}">
            <span class="material-symbols-outlined">{{ $entry->rule_matched ? 'check' : 'close' }}</span>
          </div>
          <div class="timeline-content">
            <h3 class="hypothesis-title">Rule: {{ $entry->rule_name }}</h3>
            <ul class="rule-list">
              @foreach($entry->conditions_evaluated as $cond)
              <li class="rule-item {{ $cond['passed'] ? 'match' : 'no-match' }}">
                <span class="rule-condition-text">
                  <span style="color:var(--secondary-fixed);font-weight:600;">{{ strtoupper(str_replace('_',' ',$cond['field'])) }}</span>
                  <span style="color:var(--primary);margin:0 4px;">{{ $cond['operator'] }}</span>
                  <strong>{{ $cond['value'] }}</strong>
                </span>
                <span class="rule-actual">Actual: {{ $cond['actual'] ?? 'N/A' }}</span>
                <span class="rule-badge {{ $cond['passed'] ? 'matched' : 'failed' }}">
                  {{ $cond['passed'] ? 'MATCHED' : 'FAILED' }}
                </span>
              </li>
              @endforeach
            </ul>
          </div>
        </div>

      @endforeach

      <div class="timeline-item">
        <div class="timeline-dot {{ $transaction->status === 'fraud' ? 'error' : ($transaction->status === 'suspicious' ? 'warning' : 'success') }}">
          <span class="material-symbols-outlined">
            {{ $transaction->status === 'fraud' ? 'gpp_bad' : ($transaction->status === 'suspicious' ? 'warning' : 'check_circle') }}
          </span>
        </div>
        <div class="timeline-content">
          <h3 class="hypothesis-title" style="margin-bottom:0;">
            Conclusion: Transaction classified as
            <span class="conclusion-{{ $transaction->status }}">{{ strtoupper($transaction->status) }}</span>
            with {{ $transaction->confidence_score }}% confidence.
          </h3>
        </div>
      </div>

    </div>
  </div>

@endsection

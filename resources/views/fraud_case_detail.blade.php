@extends('layouts.app')
@section('title', $case->case_number)
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/fraud_cases_style.css') }}">
@endsection

@section('content')

  <header class="page-header" style="margin-bottom:8px;">
    <div>
      <h1 class="page-title">Fraud Case Management</h1>
      <p class="page-subtitle">Track, investigate, and resolve transactions flagged as Fraud or Suspicious.</p>
    </div>
    @if(auth()->user()->isAdmin())
      <form method="POST" action="{{ route('fraud-cases.destroy', $case) }}"
            onsubmit="return confirm('Permanently delete {{ addslashes($case->case_number) }}? This action cannot be undone.')">
        @csrf @method('DELETE')
        <button type="submit" class="action-btn btn-delete-case">
          <span class="material-symbols-outlined">delete_forever</span>
          Delete Case
        </button>
      </form>
    @endif
  </header>

  @if(session('success'))
    <div class="fc-alert fc-alert-success">
      <span class="material-symbols-outlined">check_circle</span>
      {{ session('success') }}
    </div>
  @endif
  @if($errors->any())
    <div class="fc-alert fc-alert-error">
      <span class="material-symbols-outlined">error</span>
      <ul class="fc-alert-list">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <a href="{{ route('fraud-cases.index') }}" class="case-back-link" style="margin-bottom:16px;display:inline-flex;">
    <span class="material-symbols-outlined">arrow_back</span>
    All Cases
  </a>

  <div class="case-detail-wrap">
    <div class="glass-card no-hover">

      <div class="detail-header">
        <div class="detail-title-group">
          <h2 class="detail-title">{{ $case->case_number }} Investigation</h2>
          <div class="detail-meta">
            <span>
              <span class="material-symbols-outlined">receipt_long</span>
              Transaction #{{ $case->transaction_id }}
            </span>
            <span>
              <span class="material-symbols-outlined">calendar_today</span>
              {{ $case->created_at->format('M d, Y H:i') }}
            </span>
            @if($case->assignedUser)
            <span>
              <span class="material-symbols-outlined">person</span>
              {{ $case->assignedUser->name }}
            </span>
            @endif
          </div>
        </div>
        <span class="case-status-pill {{ $case->status }}">
          @if($case->status === 'new_alert')
            <span class="status-pip-pulse" style="width:8px;height:8px;flex-shrink:0;"></span>
          @endif
          {{ $case->status_label }}
        </span>
      </div>

      <div class="tx-summary-grid" style="margin-top:20px;padding-top:20px;border-top:1px solid rgba(255,255,255,0.06);">
        <div class="tx-summary-item">
          <span class="tx-summary-label">Amount</span>
          <span class="tx-summary-value">${{ number_format($case->transaction->amount, 2) }}</span>
        </div>
        <div class="tx-summary-item">
          <span class="tx-summary-label">Type</span>
          <span class="tx-summary-value">{{ ucfirst($case->transaction->transaction_type) }}</span>
        </div>
        <div class="tx-summary-item">
          <span class="tx-summary-label">Location</span>
          <span class="tx-summary-value">{{ $case->transaction->location }}</span>
        </div>
        <div class="tx-summary-item">
          <span class="tx-summary-label">Engine Confidence</span>
          <span class="tx-summary-value"
            style="color:{{ $case->transaction->status === 'fraud' ? 'var(--error)' : ($case->transaction->status === 'suspicious' ? '#ffd166' : 'var(--secondary-fixed)') }}">
            {{ $case->transaction->confidence_score }}%
          </span>
        </div>
      </div>

      <div class="evidence-box" style="margin-top:20px;">
        <h3 class="evidence-title">
          <span class="material-symbols-outlined">policy</span>
          Evidence Summary (Trace Log)
        </h3>
        <ul class="evidence-list">
          @forelse($case->transaction->traceLogs->where('rule_matched', true) as $log)
          <li class="evidence-item">
            <span class="material-symbols-outlined icon-error">gpp_bad</span>
            <span>
              Rule "<strong>{{ $log->rule_name }}</strong>" triggered —
              {{ count($log->conditions_evaluated) }} condition(s) matched.
            </span>
          </li>
          @empty
          <li class="evidence-item">
            <span class="material-symbols-outlined icon-info">info</span>
            <span>No rules triggered. Transaction defaulted to normal classification.</span>
          </li>
          @endforelse
          <li class="evidence-item">
            <span class="material-symbols-outlined icon-info">info</span>
            <span>
              Engine concluded
              <strong style="color:{{ $case->transaction->status === 'fraud' ? 'var(--error)' : ($case->transaction->status === 'suspicious' ? '#ffd166' : 'var(--secondary-fixed)') }}">
                {{ strtoupper($case->transaction->status) }}
              </strong>
              with {{ $case->transaction->confidence_score }}% confidence.
              <a href="{{ route('fraud-analysis.show', $case->transaction) }}"
                 style="color:var(--primary);margin-left:6px;text-decoration:none;font-weight:500;">
                View full trace →
              </a>
            </span>
          </li>
        </ul>
      </div>

      @php
        $isAdmin  = auth()->user()->isAdmin();
        $formAction = $isAdmin
          ? route('fraud-cases.update', $case)
          : route('fraud-cases.update-status', $case);
        $formMethod = $isAdmin ? 'PUT' : 'PATCH';
      @endphp

      <form action="{{ $formAction }}" method="POST"
            style="margin-top:24px;padding-top:20px;border-top:1px solid rgba(255,255,255,0.06);">
        @csrf
        @method($formMethod)

        @if($isAdmin)

          <div class="case-update-section case-update-section--admin">
            <div class="status-select-wrap">
              <label class="notes-label" style="margin-bottom:8px;display:block;">Update Status</label>
              <select name="status" class="case-form-select">
                @foreach(['new_alert'=>'New Alert','under_review'=>'Under Review','verified_fraud'=>'Verified Fraud','false_positive'=>'False Positive','resolved'=>'Resolved'] as $val => $lbl)
                  <option value="{{ $val }}" {{ $case->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
              </select>
            </div>

            <div class="status-select-wrap">
              <label class="notes-label" style="margin-bottom:8px;display:block;">Assign To</label>
              <select name="assigned_to" class="case-form-select">
                <option value="">Unassigned</option>
                @foreach($analysts as $analyst)
                  <option value="{{ $analyst->id }}" {{ $case->assigned_to == $analyst->id ? 'selected' : '' }}>
                    {{ $analyst->name }} ({{ ucfirst($analyst->role) }})
                  </option>
                @endforeach
              </select>
            </div>

            <div class="notes-area">
              <label class="notes-label" for="analyst_notes">Analyst Notes</label>
              <textarea id="analyst_notes" name="analyst_notes" class="notes-input"
                placeholder="Enter investigation details, customer contact attempts, or reasons for status change…">{{ old('analyst_notes', $case->analyst_notes) }}</textarea>
            </div>
          </div>
        @else

          <div class="case-update-section">
            <div class="status-select-wrap">
              <label class="notes-label" style="margin-bottom:8px;display:block;">Update Status</label>
              <select name="status" class="case-form-select">
                @foreach(['new_alert'=>'New Alert','under_review'=>'Under Review','verified_fraud'=>'Verified Fraud','false_positive'=>'False Positive','resolved'=>'Resolved'] as $val => $lbl)
                  <option value="{{ $val }}" {{ $case->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
              </select>
            </div>
            <div class="notes-area">
              <label class="notes-label" for="analyst_notes">Analyst Contextual Notes</label>
              <textarea id="analyst_notes" name="analyst_notes" class="notes-input"
                placeholder="Enter investigation details, customer contact attempts, or reasons for status change…">{{ old('analyst_notes', $case->analyst_notes) }}</textarea>
            </div>
          </div>
        @endif

        <div class="action-buttons">
          <button type="submit" name="status" value="verified_fraud" class="action-btn btn-verify">
            <span class="material-symbols-outlined">gpp_bad</span>
            Verify as Fraud
          </button>
          <button type="submit" name="status" value="false_positive" class="action-btn btn-false-positive">
            <span class="material-symbols-outlined">gpp_good</span>
            Mark False Positive
          </button>
          <button type="submit" name="status" value="resolved" class="action-btn btn-resolve">
            <span class="material-symbols-outlined">check_circle</span>
            Resolve
          </button>
          <button type="submit" class="action-btn btn-save primary-button-glow" style="margin-left:auto;">
            <span class="material-symbols-outlined">save</span>
            Save
          </button>
        </div>
      </form>

    </div>
  </div>

@endsection

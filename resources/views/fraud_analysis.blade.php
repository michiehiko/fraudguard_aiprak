@extends('layouts.app')
@section('title', 'Fraud Analysis')
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/fraud_analysis_style.css') }}">
@endsection

@section('content')
<div class="page-shell">

  <header class="page-header" style="margin-bottom:16px;flex-shrink:0;">
    <div>
      <h1 class="page-title">Fraud Analysis</h1>
      <p class="page-subtitle">All analyzed transactions and their engine results.</p>
    </div>
    @if(in_array(auth()->user()->role, ['admin','analyst']))
    <a href="{{ route('transactions.create') }}" class="primary-button primary-button-glow" style="font-size:13px;padding:9px 18px;">
      <span class="material-symbols-outlined" style="font-size:16px;margin-bottom:0;">add</span>
      New Transaction
    </a>
    @endif
  </header>

  <div class="list-toolbar" style="flex-shrink:0;">
    <form method="GET" action="{{ route('fraud-analysis.index') }}" class="search-form">
      @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <div class="search-wrap">
        <span class="material-symbols-outlined search-icon">search</span>
        <input type="text" name="q" class="search-input" placeholder="Search by ID, location, type, or analyst…"
               value="{{ request('q') }}" autocomplete="off">
        @if(request('q'))
          <a href="{{ route('fraud-analysis.index', array_filter(['status' => request('status')])) }}"
             class="search-clear" title="Clear search">
            <span class="material-symbols-outlined">close</span>
          </a>
        @endif
      </div>
    </form>

    <div class="filter-tabs">
      @php
        $base     = array_filter(['q' => request('q')]);
        $isCases  = request('status') === 'cases';
      @endphp
      <a href="{{ route('fraud-analysis.index', $base) }}"
         class="filter-tab {{ !request('status') ? 'active' : '' }}">
        All
        <span class="filter-tab-count">{{ \App\Models\Transaction::whereNotNull('status')->count() }}</span>
      </a>
      <a href="{{ route('fraud-analysis.index', array_merge($base, ['status'=>'fraud'])) }}"
         class="filter-tab filter-tab-fraud {{ request('status')==='fraud' ? 'active' : '' }}">
        <span class="material-symbols-outlined">gpp_bad</span>
        Fraud
      </a>
      <a href="{{ route('fraud-analysis.index', array_merge($base, ['status'=>'suspicious'])) }}"
         class="filter-tab filter-tab-suspicious {{ request('status')==='suspicious' ? 'active' : '' }}">
        <span class="material-symbols-outlined">warning</span>
        Suspicious
      </a>
      <a href="{{ route('fraud-analysis.index', array_merge($base, ['status'=>'normal'])) }}"
         class="filter-tab filter-tab-normal {{ request('status')==='normal' ? 'active' : '' }}">
        <span class="material-symbols-outlined">check_circle</span>
        Normal
      </a>
      <a href="{{ route('fraud-analysis.index', array_merge($base, ['status'=>'cases'])) }}"
         class="filter-tab filter-tab-cases {{ $isCases ? 'active' : '' }}">
        <span class="material-symbols-outlined">gavel</span>
        Cases
      </a>
    </div>
  </div>

  <div class="list-scroll-box">

    @if($transactions->isEmpty())
      <div class="list-empty">
        <span class="material-symbols-outlined">analytics</span>
        <p>No transactions found.</p>
        @if(request('q') || request('status'))
          <a href="{{ route('fraud-analysis.index') }}" class="list-empty-link">Clear filters</a>
        @endif
      </div>
    @else
      <div class="tx-list">
        @foreach($transactions as $tx)
        @php
          $cardHref = ($isCases && $tx->fraudCase)
            ? route('fraud-cases.show', $tx->fraudCase)
            : route('fraud-analysis.show', $tx);
        @endphp
        <a href="{{ $cardHref }}" class="tx-card tx-card-{{ $tx->status }}">

          <div class="tx-card-left">
            <div class="tx-card-head">
              @if($tx->fraudCase)
                <span class="tx-id-tag tx-id-case">{{ $tx->fraudCase->case_number }}</span>
              @else
                <span class="tx-id-tag">#{{ $tx->id }}</span>
              @endif
              <span class="tx-status-pill tx-status-{{ $tx->status }}">
                @if($tx->status === 'fraud')
                  <span class="material-symbols-outlined">gpp_bad</span>
                @elseif($tx->status === 'suspicious')
                  <span class="material-symbols-outlined">warning</span>
                @else
                  <span class="material-symbols-outlined">check_circle</span>
                @endif
                {{ ucfirst($tx->status) }}
              </span>
              @if($tx->fraudCase && !$isCases)
                <span class="tx-case-badge tx-case-badge-{{ $tx->fraudCase->status }}"
                      onclick="event.preventDefault(); event.stopPropagation(); window.location='{{ route('fraud-cases.show', $tx->fraudCase) }}';"
                      title="Open case {{ $tx->fraudCase->case_number }}"
                      role="link">
                  <span class="material-symbols-outlined">gavel</span>
                  {{ $tx->fraudCase->status_label }}
                </span>
              @endif
            </div>
            <div class="tx-amount">${{ number_format($tx->amount, 2) }}</div>
            <div class="tx-card-meta">
              <span class="tx-meta-item">
                <span class="material-symbols-outlined">swap_horiz</span>
                {{ ucfirst($tx->transaction_type) }}
              </span>
              <span class="tx-meta-item">
                <span class="material-symbols-outlined">location_on</span>
                {{ Str::limit($tx->location, 30) }}
              </span>
              <span class="tx-meta-item">
                <span class="material-symbols-outlined">person</span>
                {{ $tx->submitter->name ?? '—' }}
              </span>
              <span class="tx-meta-item">
                <span class="material-symbols-outlined">schedule</span>
                {{ $tx->analyzed_at?->diffForHumans() ?? '—' }}
              </span>
              @if($isCases && $tx->fraudCase)
                <span class="tx-meta-item">
                  <span class="material-symbols-outlined">{{ $tx->fraudCase->assigned_to ? 'manage_accounts' : 'person_off' }}</span>
                  {{ $tx->fraudCase->assignedUser?->name ?? 'Unassigned' }}
                </span>
              @endif
            </div>
          </div>

          <div class="tx-card-right">
            <div class="tx-confidence-block">
              @if($isCases && $tx->fraudCase)
                <span class="tx-confidence-label">Case Status</span>
                <span class="tx-case-status-val tx-case-status-val-{{ $tx->fraudCase->status }}">
                  {{ $tx->fraudCase->status_label }}
                </span>
              @else
                <span class="tx-confidence-label">Confidence</span>
                <span class="tx-confidence-val tx-conf-{{ $tx->status }}">{{ $tx->confidence_score }}%</span>
                <div class="tx-conf-bar">
                  <div class="tx-conf-fill tx-conf-fill-{{ $tx->status }}"
                       style="width:{{ $tx->confidence_score }}%"></div>
                </div>
              @endif
            </div>
            <span class="tx-trace-btn">
              {{ $isCases ? 'Manage Case' : 'View Trace' }}
              <span class="material-symbols-outlined">arrow_forward</span>
            </span>
          </div>

        </a>
        @endforeach
      </div>

      @if($transactions->hasPages())
        <div class="list-pagination">
          {{ $transactions->links('vendor.pagination.kb') }}
        </div>
      @endif
    @endif

  </div>

</div>
@endsection

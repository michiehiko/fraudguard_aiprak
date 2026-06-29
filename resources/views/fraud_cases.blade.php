@extends('layouts.app')
@section('title', 'Fraud Cases')
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/fraud_cases_style.css') }}">
@endsection

@section('content')
<div class="page-shell">

  <header class="page-header" style="margin-bottom:16px;flex-shrink:0;">
    <div>
      <h1 class="page-title">Fraud Case Management</h1>
      <p class="page-subtitle">Track, investigate, and resolve flagged transactions.</p>
    </div>
    <div class="page-header-actions">
      <button id="btn-select-mode" class="btn-outline-header" onclick="enterSelectMode()">
        <span class="material-symbols-outlined">checklist</span>
        Select
      </button>
      <button id="btn-cancel-select" class="btn-outline-header" onclick="exitSelectMode()" style="display:none;">
        <span class="material-symbols-outlined">close</span>
        Cancel
      </button>
      @if(auth()->user()->isAdmin())
        <button id="btn-new-case" class="primary-button primary-button-glow" onclick="openCreateModal()">
          <span class="material-symbols-outlined" style="font-size:16px;margin-bottom:0;">add</span>
          New Case
        </button>
      @endif
    </div>
  </header>

  @if(session('success'))
    <div class="fc-alert fc-alert-success" style="flex-shrink:0;">
      <span class="material-symbols-outlined">check_circle</span>
      {{ session('success') }}
    </div>
  @endif
  @if($errors->any())
    <div class="fc-alert fc-alert-error" style="flex-shrink:0;">
      <span class="material-symbols-outlined">error</span>
      <ul class="fc-alert-list">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="list-toolbar" style="flex-shrink:0;">
    <form method="GET" action="{{ route('fraud-cases.index') }}" class="search-form">
      @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
      @endif
      <div class="search-wrap">
        <span class="material-symbols-outlined search-icon">search</span>
        <input type="text" name="q" class="search-input"
               placeholder="Search by case number, location, type, or analyst…"
               value="{{ request('q') }}" autocomplete="off">
        @if(request('q'))
          <a href="{{ route('fraud-cases.index', array_filter(['status' => request('status')])) }}"
             class="search-clear" title="Clear search">
            <span class="material-symbols-outlined">close</span>
          </a>
        @endif
      </div>
    </form>

    <div class="filter-tabs">
      @php $base = array_filter(['q' => request('q')]); @endphp
      <a href="{{ route('fraud-cases.index', $base) }}"
         class="filter-tab {{ !request('status') ? 'active' : '' }}">All</a>
      <a href="{{ route('fraud-cases.index', array_merge($base, ['status'=>'new_alert'])) }}"
         class="filter-tab filter-tab-new {{ request('status')==='new_alert' ? 'active' : '' }}">
        <span class="status-pip-pulse" style="width:7px;height:7px;flex-shrink:0;"></span>
        New Alert
      </a>
      <a href="{{ route('fraud-cases.index', array_merge($base, ['status'=>'under_review'])) }}"
         class="filter-tab filter-tab-review {{ request('status')==='under_review' ? 'active' : '' }}">
        Under Review
      </a>
      <a href="{{ route('fraud-cases.index', array_merge($base, ['status'=>'verified_fraud'])) }}"
         class="filter-tab filter-tab-fraud {{ request('status')==='verified_fraud' ? 'active' : '' }}">
        Verified Fraud
      </a>
      <a href="{{ route('fraud-cases.index', array_merge($base, ['status'=>'false_positive'])) }}"
         class="filter-tab filter-tab-fp {{ request('status')==='false_positive' ? 'active' : '' }}">
        False Positive
      </a>
      <a href="{{ route('fraud-cases.index', array_merge($base, ['status'=>'resolved'])) }}"
         class="filter-tab filter-tab-resolved {{ request('status')==='resolved' ? 'active' : '' }}">
        Resolved
      </a>
    </div>
  </div>

  <form id="bulk-delete-form" method="POST" action="{{ route('fraud-cases.bulk-destroy') }}" style="display:none;">
    @csrf
  </form>

  <div class="list-scroll-box" id="cases-grid">

    @if($cases->isEmpty())
      <div class="list-empty">
        <span class="material-symbols-outlined">inbox</span>
        <p>No cases found.</p>
        @if(request('q') || request('status'))
          <a href="{{ route('fraud-cases.index') }}" class="list-empty-link">Clear filters</a>
        @endif
      </div>
    @else
      <div class="cases-list">
        @foreach($cases as $case)
        <div class="case-card-wrapper" data-case-id="{{ $case->id }}">

          <label class="case-select-checkbox" onclick="event.stopPropagation();">
            <input type="checkbox" value="{{ $case->id }}" class="case-checkbox" onchange="onCheckChange()">
            <span class="case-checkbox-visual">
              <span class="material-symbols-outlined">check</span>
            </span>
          </label>

          <a href="{{ route('fraud-cases.show', $case) }}" class="case-card" onclick="return handleCardClick(event, this)">

            <div class="case-card-top">
              <span class="case-number">{{ $case->case_number }}</span>
              <span class="case-tx-status"
                style="color:{{ $case->transaction->status === 'fraud' ? 'var(--error)' : ($case->transaction->status === 'suspicious' ? '#ffd166' : 'var(--secondary-fixed)') }}">
                {{ ucfirst($case->transaction->status) }}
              </span>
            </div>

            <div class="case-card-meta">
              <span class="case-meta-item">
                <span class="material-symbols-outlined">payments</span>
                ${{ number_format($case->transaction->amount, 2) }}
              </span>
              <span class="case-meta-item">
                <span class="material-symbols-outlined">swap_horiz</span>
                {{ ucfirst($case->transaction->transaction_type) }}
              </span>
              <span class="case-meta-item">
                <span class="material-symbols-outlined">location_on</span>
                {{ Str::limit($case->transaction->location, 22) }}
              </span>
              @if($case->assignedUser)
              <span class="case-meta-item">
                <span class="material-symbols-outlined">person</span>
                {{ $case->assignedUser->name }}
              </span>
              @endif
            </div>

            <div class="case-card-status">
              <span class="case-time-label">{{ $case->created_at->diffForHumans() }}</span>
              <span class="case-status-pill {{ $case->status }}">
                @if($case->status === 'new_alert')
                  <span class="status-pip-pulse" style="width:8px;height:8px;flex-shrink:0;"></span>
                @endif
                {{ $case->status_label }}
              </span>
            </div>

          </a>

          @if(auth()->user()->isAdmin())
          <form method="POST" action="{{ route('fraud-cases.destroy', $case) }}" class="case-delete-form"
                onsubmit="return confirm('Permanently delete {{ addslashes($case->case_number) }}? This cannot be undone.')">
            @csrf @method('DELETE')
            <button type="submit" class="case-delete-btn" title="Delete case">
              <span class="material-symbols-outlined">delete</span>
            </button>
          </form>
          @endif

        </div>
        @endforeach
      </div>

      @if($cases->hasPages())
        <div class="list-pagination">
          {{ $cases->links('vendor.pagination.kb') }}
        </div>
      @endif
    @endif

  </div>

  <div class="bulk-bar" id="bulk-bar">
    <div class="bulk-bar-inner">
      <div class="bulk-bar-info">
        <span class="material-symbols-outlined">check_box</span>
        <span id="bulk-count-label">0 selected</span>
      </div>
      <div class="bulk-bar-actions">
        <button type="button" class="bulk-btn-select-all" id="btn-select-all" onclick="toggleSelectAll()">
          <span class="material-symbols-outlined" id="select-all-icon">select_all</span>
          <span id="select-all-label">Select All</span>
        </button>
        <button type="button" class="bulk-btn-delete" id="btn-bulk-delete" onclick="submitBulkDelete()" disabled>
          <span class="material-symbols-outlined">delete_sweep</span>
          Delete Selected
        </button>
      </div>
    </div>
  </div>

  @if(auth()->user()->isAdmin())
  <div class="modal-backdrop" id="create-modal" onclick="closeCreateModal(event)">
    <div class="modal-panel">
      <div class="modal-header">
        <div class="modal-title-group">
          <span class="material-symbols-outlined modal-title-icon">add_circle</span>
          <h2 class="modal-title">Open New Case</h2>
        </div>
        <button type="button" class="modal-close-btn" onclick="closeCreateModal()">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>

      <form action="{{ route('fraud-cases.store') }}" method="POST" class="modal-form">
        @csrf

        <div class="modal-form-group">
          <label class="modal-label">Transaction</label>
          @if($availableTransactions->isEmpty())
            <p class="modal-empty-hint">All transactions already have cases.</p>
          @else
            <select name="transaction_id" class="modal-select" required>
              <option value="" disabled selected>Select a transaction…</option>
              @foreach($availableTransactions as $tx)
                <option value="{{ $tx->id }}">
                  #{{ $tx->id }} — ${{ number_format($tx->amount, 2) }}
                  · {{ ucfirst($tx->transaction_type) }}
                  · {{ ucfirst($tx->status) }}
                  · {{ Str::limit($tx->location, 28) }}
                </option>
              @endforeach
            </select>
          @endif
        </div>

        <div class="modal-form-row">
          <div class="modal-form-group">
            <label class="modal-label">Initial Status</label>
            <select name="status" class="modal-select" required>
              <option value="new_alert">New Alert</option>
              <option value="under_review">Under Review</option>
              <option value="verified_fraud">Verified Fraud</option>
              <option value="false_positive">False Positive</option>
              <option value="resolved">Resolved</option>
            </select>
          </div>

          <div class="modal-form-group">
            <label class="modal-label">Assign To</label>
            <select name="assigned_to" class="modal-select">
              <option value="">Unassigned</option>
              @foreach($analysts as $analyst)
                <option value="{{ $analyst->id }}">
                  {{ $analyst->name }} ({{ ucfirst($analyst->role) }})
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="modal-form-group">
          <label class="modal-label">Initial Notes <span class="modal-label-optional">(optional)</span></label>
          <textarea name="analyst_notes" class="modal-textarea" rows="3"
            placeholder="Reason for manual case creation, initial observations…"></textarea>
        </div>

        <div class="modal-actions">
          <button type="button" class="modal-btn-cancel" onclick="closeCreateModal()">Cancel</button>
          <button type="submit" class="primary-button primary-button-glow"
            {{ $availableTransactions->isEmpty() ? 'disabled' : '' }}>
            <span class="material-symbols-outlined" style="font-size:16px;margin-bottom:0;">add_circle</span>
            Create Case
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
  let inSelectMode = false;
  let allSelected  = false;

  function enterSelectMode() {
    inSelectMode = true;
    document.getElementById('cases-grid').classList.add('select-mode');
    document.getElementById('btn-select-mode').style.display   = 'none';
    document.getElementById('btn-cancel-select').style.display = '';
    document.getElementById('bulk-bar').classList.add('visible');
    @if(auth()->user()->isAdmin())
    document.getElementById('btn-new-case').style.display = 'none';
    @endif
    onCheckChange();
  }

  function exitSelectMode() {
    inSelectMode = false;
    document.getElementById('cases-grid').classList.remove('select-mode');
    document.getElementById('btn-select-mode').style.display   = '';
    document.getElementById('btn-cancel-select').style.display = 'none';
    document.getElementById('bulk-bar').classList.remove('visible');
    @if(auth()->user()->isAdmin())
    document.getElementById('btn-new-case').style.display = '';
    @endif
    document.querySelectorAll('.case-checkbox').forEach(cb => cb.checked = false);
    document.querySelectorAll('.case-card-wrapper').forEach(w => w.classList.remove('selected'));
    allSelected = false;
    updateSelectAllBtn();
  }

  function handleCardClick(e, anchor) {
    if (!inSelectMode) return true;
    e.preventDefault();
    const wrapper  = anchor.closest('.case-card-wrapper');
    const checkbox = wrapper.querySelector('.case-checkbox');
    checkbox.checked = !checkbox.checked;
    onCheckChange();
    return false;
  }

  function onCheckChange() {
    const checkboxes = document.querySelectorAll('.case-checkbox');
    let count = 0;
    checkboxes.forEach(cb => {
      const wrapper = cb.closest('.case-card-wrapper');
      if (cb.checked) { count++; wrapper.classList.add('selected'); }
      else            { wrapper.classList.remove('selected'); }
    });
    document.getElementById('bulk-count-label').textContent =
      count === 0 ? '0 selected' : count + ' selected';
    document.getElementById('btn-bulk-delete').disabled = count === 0;
    allSelected = count === checkboxes.length && checkboxes.length > 0;
    updateSelectAllBtn();
  }

  function toggleSelectAll() {
    allSelected = !allSelected;
    document.querySelectorAll('.case-checkbox').forEach(cb => { cb.checked = allSelected; });
    document.querySelectorAll('.case-card-wrapper').forEach(w => {
      allSelected ? w.classList.add('selected') : w.classList.remove('selected');
    });
    onCheckChange();
  }

  function updateSelectAllBtn() {
    document.getElementById('select-all-icon').textContent  = allSelected ? 'deselect'    : 'select_all';
    document.getElementById('select-all-label').textContent = allSelected ? 'Deselect All' : 'Select All';
  }

  function submitBulkDelete() {
    const checked = [...document.querySelectorAll('.case-checkbox:checked')];
    if (!checked.length) return;
    const n = checked.length;
    if (!confirm(`Permanently delete ${n} case${n > 1 ? 's' : ''}? This cannot be undone.`)) return;
    const form = document.getElementById('bulk-delete-form');
    form.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
    checked.forEach(cb => {
      const input = document.createElement('input');
      input.type  = 'hidden';
      input.name  = 'ids[]';
      input.value = cb.value;
      form.appendChild(input);
    });
    form.submit();
  }

  function openCreateModal() {
    document.getElementById('create-modal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeCreateModal(e) {
    if (e && e.target !== document.getElementById('create-modal')) return;
    document.getElementById('create-modal')?.classList.remove('open');
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      closeCreateModal();
      if (inSelectMode) exitSelectMode();
    }
  });
</script>
@endsection

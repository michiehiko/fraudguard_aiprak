@extends('layouts.app')
@section('title', 'Transaction Simulation')
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/transaction_simulation_style.css') }}">
@endsection

@section('content')
  <header class="page-header">
    <h1 class="page-title">Transaction Simulation</h1>
    <p class="page-subtitle">Input data manually or bulk upload to run the Backward Chaining Engine.</p>
  </header>

  @if($errors->any())
    <div style="background:rgba(255,180,171,0.1);border:1px solid var(--error);border-radius:var(--border-radius-lg);padding:12px 16px;margin-bottom:16px;color:var(--error);font-size:14px;">
      <ul style="margin:0;padding-left:16px;">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <div class="glass-card">
    <div class="tabs-container">
      <button class="tab-btn active" id="tab-manual" onclick="switchTab('manual')">Manual Entry</button>
      <button class="tab-btn" id="tab-bulk" onclick="switchTab('bulk')">Bulk Upload (CSV)</button>
    </div>

    <div id="content-manual" class="tab-content active">
      <form id="simulation-form" action="{{ route('transactions.store') }}" method="POST">
        @csrf
        <div class="simulation-form">
          <div class="form-group">
            <label class="form-label" for="amount">Transaction Amount ($)</label>
            <input type="number" step="0.01" id="amount" name="amount" class="form-input"
                   placeholder="e.g. 5000.00" value="{{ old('amount') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="location">Location / Region</label>
            <input type="text" id="location" name="location" class="form-input"
                   placeholder="e.g. Unknown IP, Nigeria" value="{{ old('location') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="device_id">Device ID</label>
            <input type="text" id="device_id" name="device_id" class="form-input"
                   placeholder="e.g. DEV-8902A" value="{{ old('device_id') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="time_of_transaction">Time of Transaction</label>
            <input type="time" id="time_of_transaction" name="time_of_transaction" class="form-input"
                   value="{{ old('time_of_transaction') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="account_history">Account History Context</label>
            <select id="account_history" name="account_history" class="form-select">
              <option value="normal"     {{ old('account_history') === 'normal'     ? 'selected' : '' }}>Normal behavior</option>
              <option value="suspicious" {{ old('account_history') === 'suspicious' ? 'selected' : '' }}>Previous suspicious activities</option>
              <option value="new"        {{ old('account_history') === 'new'        ? 'selected' : '' }}>New account</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="transaction_type">Transaction Type</label>
            <select id="transaction_type" name="transaction_type" class="form-select">
              <option value="transfer"   {{ old('transaction_type') === 'transfer'   ? 'selected' : '' }}>Wire Transfer</option>
              <option value="withdrawal" {{ old('transaction_type') === 'withdrawal' ? 'selected' : '' }}>ATM Withdrawal</option>
              <option value="payment"    {{ old('transaction_type') === 'payment'    ? 'selected' : '' }}>Online Payment</option>
            </select>
          </div>
        </div>

        <div class="action-section">
          <button type="submit" class="primary-button primary-button-glow run-detection-btn">
            Run Detection
            <span class="material-symbols-outlined">play_arrow</span>
          </button>
        </div>
      </form>
    </div>

    <div id="content-bulk" class="tab-content">
      <form action="{{ route('transactions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="bulk_mode" value="1">
        <div class="upload-zone">
          <span class="material-symbols-outlined upload-icon">upload_file</span>
          <h3 class="upload-title">Drag &amp; Drop Files Here</h3>
          <p class="upload-desc">Supported formats: .csv &nbsp;|&nbsp; Columns: amount, location, device_id, time_of_transaction, account_history, transaction_type</p>
          <input type="file" name="csv_file" accept=".csv" style="display:none;" id="csvFile">
          <button type="button" class="browse-btn" onclick="document.getElementById('csvFile').click()">Browse Files</button>
          <p id="csv-filename" style="margin-top:8px;font-size:13px;color:var(--primary);"></p>
        </div>
        <div class="action-section">
          <button type="submit" class="primary-button primary-button-glow run-detection-btn">
            Upload &amp; Run Detection
            <span class="material-symbols-outlined">play_arrow</span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('scripts')
<script>
function switchTab(tabId) {
  ['manual','bulk'].forEach(t => {
    document.getElementById('tab-' + t).classList.remove('active');
    document.getElementById('content-' + t).classList.remove('active');
  });
  document.getElementById('tab-' + tabId).classList.add('active');
  document.getElementById('content-' + tabId).classList.add('active');
}
document.getElementById('csvFile')?.addEventListener('change', function() {
  document.getElementById('csv-filename').textContent = this.files[0]?.name ?? '';
});
</script>
@endsection

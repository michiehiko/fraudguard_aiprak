@extends('layouts.app')
@section('title', 'Reports')
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/reports_style.css') }}">
@endsection

@section('content')
  <header class="page-header">
    <div>
      <h1 class="page-title">Reports &amp; Exports</h1>
      <p class="page-subtitle">Generate custom summary and inference reports for compliance.</p>
    </div>
  </header>

  <form action="{{ route('reports.export') }}" method="POST" id="report-form">
    @csrf

    <div class="glass-card filters-card">
      <h2 class="filters-title">
        <span class="material-symbols-outlined primary-text">filter_alt</span>
        Report Filters
      </h2>
      <div class="filters-grid">
        <div class="filter-group">
          <label class="filter-label">Start Date</label>
          <input type="date" name="date_from" class="filter-input" value="{{ old('date_from') }}">
        </div>
        <div class="filter-group">
          <label class="filter-label">End Date</label>
          <input type="date" name="date_to" class="filter-input" value="{{ old('date_to') }}">
        </div>
        <div class="filter-group">
          <label class="filter-label">Transaction Status</label>
          <select name="status" class="filter-select">
            <option value="">All Statuses</option>
            <option value="fraud"      {{ old('status') === 'fraud'      ? 'selected' : '' }}>Fraud</option>
            <option value="suspicious" {{ old('status') === 'suspicious' ? 'selected' : '' }}>Suspicious</option>
            <option value="normal"     {{ old('status') === 'normal'     ? 'selected' : '' }}>Normal</option>
          </select>
        </div>
      </div>
    </div>

    <div class="glass-card" style="margin-top:16px;">
      <div class="preview-header-bar">
        <h2 class="preview-title">
          <span class="material-symbols-outlined primary-text">bar_chart</span>
          Summary
        </h2>
        <div class="export-group">
          <button type="submit" name="format" value="pdf" class="btn-export pdf">
            <span class="material-symbols-outlined">picture_as_pdf</span>
            Export to PDF
          </button>
          <button type="submit" name="format" value="excel" class="btn-export excel">
            <span class="material-symbols-outlined">table_chart</span>
            Export to Excel
          </button>
        </div>
      </div>

      <div class="report-meta-info">
        <div class="meta-item">
          <span class="meta-label">Total Analyzed</span>
          <span class="meta-value">{{ number_format($stats['total']) }}</span>
        </div>
        <div class="meta-item">
          <span class="meta-label">Fraud</span>
          <span class="meta-value" style="color:var(--error);">{{ number_format($stats['fraud']) }}</span>
        </div>
        <div class="meta-item">
          <span class="meta-label">Suspicious</span>
          <span class="meta-value" style="color:var(--primary);">{{ number_format($stats['suspicious']) }}</span>
        </div>
        <div class="meta-item">
          <span class="meta-label">Normal</span>
          <span class="meta-value" style="color:var(--secondary-fixed);">{{ number_format($stats['normal']) }}</span>
        </div>
        <div class="meta-item">
          <span class="meta-label">Open Cases</span>
          <span class="meta-value">{{ number_format($stats['open_cases']) }}</span>
        </div>
      </div>
    </div>
  </form>
@endsection

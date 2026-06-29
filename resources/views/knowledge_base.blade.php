@extends('layouts.app')
@section('title', 'Knowledge Base')
@section('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/knowledge_base_style.css') }}">
@endsection

@section('content')
<div class="kb-page">

  <header class="page-header">
    <div>
      <h1 class="page-title">Knowledge Base</h1>
      <p class="page-subtitle">Manage inference rules and deductive logic blocks for the expert system.</p>
    </div>
    <button class="primary-button primary-button-glow" onclick="document.getElementById('rule-builder').scrollIntoView({behavior:'smooth'})">
      <span class="material-symbols-outlined">add</span>
      New Rule
    </button>
  </header>

  @if(session('success'))
    <div class="kb-alert kb-alert-success">
      <span class="material-symbols-outlined">check_circle</span>
      {{ session('success') }}
    </div>
  @endif
  @if($errors->any())
    <div class="kb-alert kb-alert-error">
      <span class="material-symbols-outlined">error</span>
      <ul class="kb-alert-list">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="kb-layout">

    <div class="glass-card rule-table-card">
      <div class="table-header-box">
        <div class="table-header-inner">
          <span class="material-symbols-outlined table-header-icon">rule</span>
          <div>
            <h2 class="builder-title">Inference Rules</h2>
            <p class="table-header-sub">{{ $rules->total() }} rule{{ $rules->total() !== 1 ? 's' : '' }} defined</p>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table class="rule-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Rule Name</th>
              <th>Hypothesis</th>
              <th>Weight</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rules as $rule)
            <tr>
              <td class="rule-id">R-{{ str_pad($rule->id, 3, '0', STR_PAD_LEFT) }}</td>
              <td>
                <div class="rule-logic">
                  <strong>{{ $rule->name }}</strong>
                  @php $conds = $rule->conditions; $extra = count($conds) - 2; @endphp
                  @foreach($conds as $i => $c)
                    @if($i < 2)
                      <br><span class="logic-op">{{ $i === 0 ? 'IF' : 'AND' }}</span>
                      {{ $c['field'] }} {{ $c['operator'] }} {{ $c['value'] }}
                    @endif
                  @endforeach
                  @if($extra > 0)
                    <span class="conditions-more">+{{ $extra }} more</span>
                  @endif
                </div>
              </td>
              <td>
                <span class="hypothesis-badge hypothesis-{{ $rule->hypothesis }}">{{ ucfirst($rule->hypothesis) }}</span>
              </td>
              <td class="weight-cell">{{ $rule->confidence_weight }}</td>
              <td>
                @if($rule->is_active)
                  <div class="rule-status status-active"><div class="status-pip-pulse"></div>Active</div>
                @else
                  <div class="rule-status status-inactive">Inactive</div>
                @endif
              </td>
              <td>
                <div class="rule-actions">
                  <button class="icon-btn edit" title="Edit rule" onclick="loadEditForm({{ $rule->id }}, {{ json_encode($rule) }})">
                    <span class="material-symbols-outlined">edit</span>
                  </button>
                  <form method="POST" action="{{ route('knowledge-base.toggle', $rule) }}" style="display:inline;">
                    @csrf @method('PATCH')
                    <button type="submit" class="icon-btn {{ $rule->is_active ? 'deactivate' : 'activate' }}" title="{{ $rule->is_active ? 'Deactivate' : 'Activate' }}">
                      <span class="material-symbols-outlined">{{ $rule->is_active ? 'toggle_on' : 'toggle_off' }}</span>
                    </button>
                  </form>
                  <form method="POST" action="{{ route('knowledge-base.destroy', $rule) }}" style="display:inline;"
                        onsubmit="return confirm('Delete rule {{ addslashes($rule->name) }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon-btn delete" title="Delete rule">
                      <span class="material-symbols-outlined">delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="empty-state">
                <span class="material-symbols-outlined empty-icon">rule</span>
                <p>No rules yet. Create one below.</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="pagination-box">{{ $rules->links('vendor.pagination.kb') }}</div>
    </div>

    <div class="glass-card rule-builder-card" id="rule-builder">
      <div class="builder-header">
        <h2 class="builder-title">
          <span class="material-symbols-outlined primary-icon">account_tree</span>
          Rule Builder
        </h2>
        <span class="form-mode-badge" id="form-mode-label">
          <span class="material-symbols-outlined">fiber_new</span>
          New Rule
        </span>
      </div>

      <form id="rule-form" action="{{ route('knowledge-base.store') }}" method="POST">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST">

        <div class="form-group">
          <label class="form-label">Rule Name</label>
          <input type="text" name="name" id="f-name" class="form-input" placeholder="e.g. High Amount + Unknown Location" required>
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label class="form-label">Hypothesis (THEN)</label>
            <select name="hypothesis" id="f-hypothesis" class="form-input form-select">
              <option value="fraud">Fraud</option>
              <option value="suspicious">Suspicious</option>
              <option value="normal">Normal</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Confidence Score <span class="label-hint">(0–100)</span></label>
            <input type="number" step="1" min="1" max="100" name="confidence_weight" id="f-weight" class="form-input" value="75" required>
            <span class="field-hint">Returned as-is when this rule fires. Fraud ≈ 75–92 · Suspicious ≈ 55–68 · Normal ≈ 78–90</span>
          </div>
        </div>

        <label class="form-label" style="margin-bottom:8px;display:block;">Conditions (IF…)</label>
        <div class="logic-block-container" id="conditions-container">
          <div class="logic-row condition-row">
            <span class="logic-op-tag">IF</span>
            <select name="conditions[0][field]" class="logic-block-select">
              <option value="amount">Amount</option>
              <option value="location">Location</option>
              <option value="device_id">Device ID</option>
              <option value="time_of_transaction">Time</option>
              <option value="account_history">Account History</option>
              <option value="transaction_type">Transaction Type</option>
            </select>
            <select name="conditions[0][operator]" class="logic-block-select operator-select">
              <option value=">">&gt;</option>
              <option value="<">&lt;</option>
              <option value=">=">&gt;=</option>
              <option value="<=">&lt;=</option>
              <option value="==">==</option>
              <option value="!=">!=</option>
              <option value="contains">contains</option>
            </select>
            <input type="text" name="conditions[0][value]" class="logic-block-input" placeholder="Value" required>
          </div>
        </div>

        <button type="button" class="add-condition-btn" onclick="addCondition()">
          <span class="material-symbols-outlined">add_circle</span>
          Add Condition
        </button>

        <div class="builder-actions">
          <button type="button" class="btn-outline" onclick="resetForm()">Cancel</button>
          <button type="submit" class="primary-button primary-button-glow">
            <span class="material-symbols-outlined">save</span> Save Rule
          </button>
        </div>
      </form>
    </div>

  </div>
</div>
@endsection

@section('scripts')
<script>
let conditionIndex = 1;

function addCondition() {
  const i = conditionIndex++;
  const container = document.getElementById('conditions-container');
  const row = document.createElement('div');
  row.className = 'logic-row condition-row';
  row.innerHTML = `
    <span class="logic-op-tag">AND</span>
    <select name="conditions[${i}][field]" class="logic-block-select">
      <option value="amount">Amount</option>
      <option value="location">Location</option>
      <option value="device_id">Device ID</option>
      <option value="time_of_transaction">Time</option>
      <option value="account_history">Account History</option>
      <option value="transaction_type">Transaction Type</option>
    </select>
    <select name="conditions[${i}][operator]" class="logic-block-select operator-select">
      <option value=">">&gt;</option>
      <option value="<">&lt;</option>
      <option value=">=">&gt;=</option>
      <option value="<=">&lt;=</option>
      <option value="==">==</option>
      <option value="!=">!=</option>
      <option value="contains">contains</option>
    </select>
    <input type="text" name="conditions[${i}][value]" class="logic-block-input" placeholder="Value" required>
    <button type="button" class="icon-btn delete row-remove-btn" onclick="this.parentElement.remove()">
      <span class="material-symbols-outlined">close</span>
    </button>`;
  container.appendChild(row);
}

function loadEditForm(id, rule) {
  document.getElementById('f-name').value = rule.name;
  document.getElementById('f-hypothesis').value = rule.hypothesis;
  document.getElementById('f-weight').value = rule.confidence_weight;
  document.getElementById('form-method').value = 'PUT';
  document.getElementById('rule-form').action = '/knowledge-base/' + id;
  document.getElementById('form-mode-label').innerHTML =
    '<span class="material-symbols-outlined">edit</span> Editing: ' + rule.name;

  const container = document.getElementById('conditions-container');
  container.innerHTML = '';
  conditionIndex = 0;
  rule.conditions.forEach((c, idx) => {
    const row = document.createElement('div');
    row.className = 'logic-row condition-row';
    row.innerHTML = `
      <span class="logic-op-tag">${idx === 0 ? 'IF' : 'AND'}</span>
      <select name="conditions[${conditionIndex}][field]" class="logic-block-select">
        ${['amount','location','device_id','time_of_transaction','account_history','transaction_type'].map(f=>`<option value="${f}" ${f===c.field?'selected':''}>${f}</option>`).join('')}
      </select>
      <select name="conditions[${conditionIndex}][operator]" class="logic-block-select operator-select">
        ${['>','<','>=','<=','==','!=','contains'].map(o=>`<option value="${o}" ${o===c.operator?'selected':''}>${o}</option>`).join('')}
      </select>
      <input type="text" name="conditions[${conditionIndex}][value]" class="logic-block-input" value="${c.value}" required>`;
    container.appendChild(row);
    conditionIndex++;
  });

  document.getElementById('rule-builder').scrollIntoView({behavior:'smooth'});
}

function resetForm() {
  document.getElementById('rule-form').reset();
  document.getElementById('form-method').value = 'POST';
  document.getElementById('rule-form').action = '{{ route('knowledge-base.store') }}';
  document.getElementById('form-mode-label').innerHTML =
    '<span class="material-symbols-outlined">fiber_new</span> New Rule';
  conditionIndex = 1;
  const container = document.getElementById('conditions-container');
  container.querySelectorAll('.condition-row:not(:first-child)').forEach(r => r.remove());
}
</script>
@endsection

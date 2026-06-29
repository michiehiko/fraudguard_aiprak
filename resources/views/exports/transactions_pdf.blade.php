<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
  h1   { font-size: 18px; margin-bottom: 4px; }
  p    { color: #666; margin: 0 0 16px; }
  table { width: 100%; border-collapse: collapse; }
  th    { background: #3c0091; color: #fff; padding: 8px; text-align: left; font-size: 11px; }
  td    { padding: 7px 8px; border-bottom: 1px solid #eee; font-size: 11px; }
  tr:nth-child(even) td { background: #f9f9f9; }
  .fraud      { color: #c0392b; font-weight: bold; }
  .suspicious { color: #e67e22; font-weight: bold; }
  .normal     { color: #27ae60; font-weight: bold; }
</style>
</head>
<body>
  <h1>FraudGuard — Transaction Report</h1>
  <p>Generated: {{ now()->format('Y-m-d H:i:s') }} &nbsp;|&nbsp; Total records: {{ $transactions->count() }}</p>

  <table>
    <thead>
      <tr>
        <th>ID</th><th>Submitted By</th><th>Amount</th><th>Location</th>
        <th>Device</th><th>Time</th><th>Acc. History</th><th>Type</th>
        <th>Status</th><th>Confidence</th><th>Analyzed At</th>
      </tr>
    </thead>
    <tbody>
      @foreach($transactions as $tx)
      <tr>
        <td>#{{ $tx->id }}</td>
        <td>{{ $tx->submitter?->name ?? '-' }}</td>
        <td>${{ number_format($tx->amount, 2) }}</td>
        <td>{{ $tx->location }}</td>
        <td>{{ $tx->device_id }}</td>
        <td>{{ $tx->time_of_transaction }}</td>
        <td>{{ ucfirst($tx->account_history) }}</td>
        <td>{{ ucfirst($tx->transaction_type) }}</td>
        <td class="{{ $tx->status }}">{{ strtoupper($tx->status) }}</td>
        <td>{{ $tx->confidence_score }}%</td>
        <td>{{ $tx->analyzed_at?->format('Y-m-d H:i') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>

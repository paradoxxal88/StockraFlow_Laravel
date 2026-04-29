@extends('layouts.app')

@section('title', 'Deliveries')



@section('content')

<div style="display:flex; align-items:center; justify-content:space-between;">
  <h1 class="page-title">Deliveries</h1>
  @if(auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
  <a href="{{ route('deliveries.create') }}" class="btn-add-parts">+ Record Delivery</a>
  @endif
</div>

{{-- Filter bar --}}
<div class="filter-row">
  <form method="GET" action="{{ route('deliveries.index') }}" style="display:flex; gap:10px;">
    <select name="status" class="filter-select" onchange="this.form.submit()">
      <option value="">All Statuses</option>
      <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Pending</option>
      <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Received</option>
      <option value="partial"  {{ request('status') === 'partial'  ? 'selected' : '' }}>Partial (Incomplete Delivery)</option>
    </select>
  </form>
</div>

{{-- Table --}}
<div class="table-card">
  <table class="delivery-table">
    <thead>
      <tr>
        <th>Delivery ID</th>
        <th>PO Reference</th>
        <th>Supplier</th>
        <th>Received By</th>
        <th>Date</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($deliveries as $delivery)
      <tr>
        <td>
          <a href="{{ route('deliveries.show', $delivery) }}" class="del-number">
            DEL-{{ str_pad($delivery->id, 4, '0', STR_PAD_LEFT) }}
          </a>
        </td>
        <td style="color:#C8C4E7;">{{ $delivery->purchaseOrder->po_number ?? '—' }}</td>
        <td>{{ $delivery->purchaseOrder->supplier->company_name ?? '—' }}</td>
        <td style="color:rgba(200,196,231,0.7);">
          @if($delivery->receivedBy)
            {{ $delivery->receivedBy->first_name ?? $delivery->receivedBy->name }}
            {{ $delivery->receivedBy->last_name ?? '' }}
          @else
            —
          @endif
        </td>
        <td style="color:rgba(200,196,231,0.7);">
          {{ $delivery->delivered_at ? $delivery->delivered_at->format('M d, Y') : '—' }}
        </td>
        <td>
          <span class="badge-delivery badge-{{ $delivery->status }}">
            {{ ucfirst($delivery->status) }}
          </span>
        </td>
        <td>
          <div class="actions-cell">
            <a href="{{ route('deliveries.show', $delivery) }}" class="action-btn edit" title="View">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#85B7EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </a>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="7" class="table-empty">No deliveries recorded yet.</td>
      </tr>
      @endforelse
    </tbody>
  </table>

  @if($deliveries->hasPages())
  <div class="pagination-bar">
    <div class="pagination-info">
      Showing {{ $deliveries->firstItem() }}–{{ $deliveries->lastItem() }} of {{ $deliveries->total() }} results
    </div>
    <div class="pagination-pages">
      {{ $deliveries->appends(request()->query())->links() }}
    </div>
  </div>
  @endif
</div>

@endsection

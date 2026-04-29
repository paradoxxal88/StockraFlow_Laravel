@extends('layouts.app')

@section('title', 'Edit Purchase Order')

@section('content')

{{-- Page header --}}
<div class="edit-po-header">
  <div>
    <h1>Edit PO <span class="po-status-badge {{ $purchase_order->status }}">{{ ucfirst(str_replace('_', ' ', $purchase_order->status)) }}</span></h1>
  </div>
  <div class="po-number-badge">{{ $purchase_order->po_number }}</div>
</div>

{{-- Readonly indicator --}}
<div class="readonly-indicator {{ $purchase_order->status !== 'draft' ? 'show' : '' }}">
  ⚠ This purchase order is locked. Only draft POs can be edited.
</div>

{{-- Main form --}}
<form id="poForm" method="POST" action="{{ route('purchase-orders.update', $purchase_order->id) }}" style="display: none;" onsubmit="Array.from(document.querySelectorAll('button[form=poForm]')).forEach(b => { b.disabled = true; b.dataset.originalText = b.innerHTML; b.innerHTML = 'Processing...'; });">
  @csrf
  @method('PATCH')
  <input type="hidden" name="supplier_id" value="{{ $purchase_order->supplier_id }}">
  <input type="hidden" name="notes" value="{{ $purchase_order->notes }}">
  @foreach($purchase_order->items as $index => $item)
    <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item->product_id }}">
    <input type="hidden" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}">
    <input type="hidden" name="items[{{ $index }}][unit_price]" value="{{ $item->unit_price }}">
  @endforeach
</form>

<div class="po-form-container">

  {{-- ── LEFT COLUMN: Form fields ── --}}
  <div>

    {{-- PO DETAILS Card --}}
    <div class="form-card">
      <h3 class="form-card-title">PO DETAILS</h3>

      {{-- Supplier (read-only) --}}
      <div class="form-group">
        <label class="form-label">Supplier</label>
        <input type="text" class="form-input" readonly value="{{ $purchase_order->supplier->company_name }}" />
      </div>

      {{-- Notes (read-only) --}}
      <div class="form-group">
        <label class="form-label">Notes</label>
        <textarea class="form-textarea" readonly>{{ $purchase_order->notes }}</textarea>
      </div>
    </div>{{-- /form-card --}}

    {{-- LINE ITEMS Card --}}
    <div class="form-card" style="margin-top: 24px;">
      <h3 class="form-card-title">LINE ITEMS</h3>

      <table class="line-items-table">
        <thead>
          <tr>
            <th style="width: 45%;">Part</th>
            <th style="width: 18%;">Qty</th>
            <th style="width: 22%;">Unit Price</th>
            <th style="width: 15%;">Subtotal</th>
          </tr>
        </thead>
        <tbody id="lineItemsBody">
          @foreach($purchase_order->items as $item)
          <tr class="line-item-row">
            <td>
              <input type="text" class="line-items-input" readonly value="{{ $item->product->name }}" />
            </td>
            <td>
              <input type="number" class="line-items-input" readonly value="{{ $item->quantity }}" />
            </td>
            <td>
              <input type="number" class="line-items-input" readonly value="{{ $item->unit_price }}" />
            </td>
            <td class="line-items-subtotal">₱{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>

      {{-- Line items total --}}
      <div class="line-items-footer">
        <div class="line-items-total-label">Total</div>
        <div class="line-items-total-value" id="lineItemsTotal">₱{{ number_format($purchase_order->total_amount, 2) }}</div>
      </div>
    </div>{{-- /form-card --}}

    {{-- Form actions (disabled for non-Draft) --}}
    @if($purchase_order->status === 'draft')
    <div class="form-actions">
      <a href="{{ route('purchase-orders.index') }}" class="btn-cancel">Cancel</a>
      <button type="submit" form="poForm" name="action" value="draft" class="btn-draft">
        Save Draft
      </button>
      <button type="submit" form="poForm" name="action" value="submit" class="btn-submit">
        Submit for Approval
      </button>
    </div>
    @endif

    {{-- Danger zone (Draft only) --}}
    @if($purchase_order->status === 'draft')
    <div class="danger-section">
      <h3 class="danger-section-title">Danger Zone</h3>
      <form method="POST" action="{{ route('purchase-orders.destroy', $purchase_order->id) }}" style="display: inline;"
            onsubmit="return confirm('Delete this draft PO? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">Delete Draft PO</button>
      </form>
    </div>
    @endif

  </div>{{-- /left column --}}

  {{-- ── RIGHT COLUMN: Order summary ── --}}
  <div>
    <div class="order-summary-card">

      {{-- Order summary section --}}
      <div class="summary-section">
        <div class="summary-section-title">Order Summary</div>
        @foreach($purchase_order->items as $item)
        <div class="summary-item">
          <span class="summary-item-label">{{ $item->product->name }} ×{{ $item->quantity }}</span>
          <span class="summary-item-value highlight">₱{{ number_format($item->quantity * $item->unit_price, 2) }}</span>
        </div>
        @endforeach
        <div class="summary-total">
          <span class="summary-total-label">Total</span>
          <span class="summary-total-value">₱{{ number_format($purchase_order->total_amount, 2) }}</span>
        </div>
      </div>

      {{-- PO Workflow section --}}
      <div class="summary-section">
        <div class="summary-section-title">PO Workflow</div>
        <div style="font-family: 'Space Grotesk', sans-serif; font-size: 9px;">
          <div class="workflow-step {{ $purchase_order->status === 'draft' ? 'active' : '' }}">
            ● Edit / Save Draft
          </div>
          <div class="workflow-step {{ $purchase_order->status === 'submitted' ? 'active' : '' }}">
            ● Submitted
          </div>
          <div class="workflow-step {{ in_array($purchase_order->status, ['approved', 'rejected']) ? ($purchase_order->status === 'approved' ? 'approved' : 'rejected') : '' }}">
            ● Approved / Rejected
            @if($purchase_order->status === 'rejected')
            <div style="font-size: 8px; color: #F5A0A0; margin-top: 6px;">
              Reason: {{ $purchase_order->rejection_reason }}
            </div>
            @endif
          </div>
          <div class="workflow-step {{ $purchase_order->status === 'received' ? 'active' : '' }}">
            ● Received
          </div>
        </div>
      </div>

      {{-- Meta section --}}
      <div class="summary-section">
        <div class="summary-section-title">Meta</div>
        <div class="summary-item">
          <span class="summary-item-label">Created By</span>
          <span class="summary-item-value">{{ $purchase_order->createdBy->name }}</span>
        </div>
        <div class="summary-item">
          <span class="summary-item-label">Created At</span>
          <span class="summary-item-value">{{ $purchase_order->created_at->format('M d, Y') }}</span>
        </div>
        @if($purchase_order->approved_by)
        <div class="summary-item">
          <span class="summary-item-label">{{ $purchase_order->status === 'rejected' ? 'Rejected' : 'Approved' }} By</span>
          <span class="summary-item-value">{{ $purchase_order->approvedBy->name }}</span>
        </div>
        @endif
      </div>

    </div>{{-- /order-summary-card --}}
  </div>{{-- /right column --}}

</div>{{-- /po-form-container --}}

@endsection
@extends('layouts.app')

@section('title', 'PO — ' . $purchase_order->po_number)

@section('content')
<div class="show-page">
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('purchase-orders.index') }}" class="btn-back">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            Purchase Orders
        </a>
        <h1 class="page-title">{{ $purchase_order->po_number }}</h1>
        <span class="badge badge-{{ $purchase_order->status }}">{{ ucfirst($purchase_order->status) }}</span>
    </div>
    {{-- Admin actions on Submitted POs only --}}
    @if(auth()->user()->isAdmin() && $purchase_order->status === 'submitted')
    <div class="page-header-actions">
        <form method="POST" action="{{ route('purchase-orders.approve', $purchase_order) }}" style="display:inline;">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-success">Approve</button>
        </form>
        <button type="button" class="btn btn-danger" onclick="document.getElementById('rejectModal').classList.add('open')">
            Reject
        </button>
    </div>
    @endif
</div>

{{-- Flash --}}
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="show-layout">

    {{-- LEFT: Main details --}}
    <div class="show-main">

        {{-- Meta --}}
        <div class="card mb-4">
            <div class="card-header"><span class="card-title">Order Details</span></div>
            <div class="card-body">
                <div class="meta-grid">
                    <div class="meta-item">
                        <div class="meta-label">PO Number</div>
                        <div class="meta-value po-number">{{ $purchase_order->po_number }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Supplier</div>
                        <div class="meta-value">{{ $purchase_order->supplier->company_name }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Created By</div>
                        <div class="meta-value">{{ $purchase_order->createdBy->name }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Created At</div>
                        <div class="meta-value">{{ $purchase_order->created_at->format('M d, Y h:i A') }}</div>
                    </div>
                    @if($purchase_order->submitted_at)
                    <div class="meta-item">
                        <div class="meta-label">Submitted At</div>
                        <div class="meta-value">{{ \Carbon\Carbon::parse($purchase_order->submitted_at)->format('M d, Y h:i A') }}</div>
                    </div>
                    @endif
                    @if($purchase_order->approved_at)
                    <div class="meta-item">
                        <div class="meta-label">{{ $purchase_order->status === 'rejected' ? 'Rejected' : 'Approved' }} By</div>
                        <div class="meta-value">{{ $purchase_order->approvedBy->name ?? '—' }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">{{ $purchase_order->status === 'rejected' ? 'Rejected' : 'Approved' }} At</div>
                        <div class="meta-value">{{ \Carbon\Carbon::parse($purchase_order->approved_at)->format('M d, Y h:i A') }}</div>
                    </div>
                    @endif
                    @if($purchase_order->notes)
                    <div class="meta-item meta-full">
                        <div class="meta-label">Notes</div>
                        <div class="meta-value">{{ $purchase_order->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Rejection reason banner --}}
        @if($purchase_order->status === 'rejected' && $purchase_order->rejection_reason)
        <div class="alert alert-danger mb-4">
            <strong>Rejection Reason:</strong> {{ $purchase_order->rejection_reason }}
        </div>
        @endif

        {{-- Line Items --}}
        <div class="card">
            <div class="card-header"><span class="card-title">Line Items</span></div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Part</th>
                        <th>SKU</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchase_order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td class="text-muted">{{ $item->product->sku }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₱{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right">₱{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="4" class="text-right"><strong>Total</strong></td>
                        <td class="text-right po-total">₱{{ number_format($purchase_order->total_amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

    {{-- RIGHT: Workflow + Summary --}}
    <div class="show-aside">

        {{-- Workflow timeline --}}
        <div class="card mb-4">
            <div class="card-header"><span class="card-title">Workflow</span></div>
            <div class="card-body">
                @php
                    $steps = ['draft','submitted','approved','received'];
                    $currentIndex = array_search($purchase_order->status, $steps);
                    if($purchase_order->status === 'rejected') $currentIndex = 2;
                @endphp
                <div class="workflow-timeline">
                    @foreach($steps as $i => $step)
                    <div class="wf-step {{ $i < $currentIndex ? 'done' : ($i === $currentIndex ? ($purchase_order->status === 'rejected' ? 'rejected' : 'current') : '') }}">
                        <div class="wf-dot"></div>
                        <div class="wf-label">{{ ucfirst($step) }}</div>
                    </div>
                    @if(!$loop->last)
                    <div class="wf-line {{ $i < $currentIndex ? 'done' : '' }}"></div>
                    @endif
                    @endforeach
                    @if($purchase_order->status === 'rejected')
                    <div class="wf-step rejected">
                        <div class="wf-dot"></div>
                        <div class="wf-label">Rejected</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="card">
            <div class="card-header"><span class="card-title">Order Summary</span></div>
            <div class="card-body">
                <div class="summary-row">
                    <span class="summary-label">Items</span>
                    <span class="summary-value">{{ $purchase_order->items->count() }} {{ Str::plural('part', $purchase_order->items->count()) }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Supplier</span>
                    <span class="summary-value">{{ $purchase_order->supplier->company_name }}</span>
                </div>
                <hr class="summary-divider"/>
                <div class="summary-row summary-total">
                    <span class="summary-label">Total</span>
                    <span class="summary-value">₱{{ number_format($purchase_order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- REJECT MODAL (Admin only) --}}
@if(auth()->user()->isAdmin())
<div class="modal-overlay" id="rejectModal">
    <div class="modal modal-sm">
        <div class="modal-header">
            <div class="modal-title">Reject Purchase Order</div>
            <button class="modal-close" onclick="document.getElementById('rejectModal').classList.remove('open')">×</button>
        </div>
        <form method="POST" action="{{ route('purchase-orders.reject', $purchase_order) }}">
            @csrf @method('PATCH')
            <div class="modal-body">
                <p class="text-muted mb-3">Rejecting <strong>{{ $purchase_order->po_number }}</strong>. A reason is required.</p>
                <div class="form-group">
                    <label for="rejection_reason">Rejection Reason</label>
                    <textarea name="rejection_reason" id="rejection_reason" class="form-control @error('rejection_reason') is-invalid @enderror"
                        rows="3" placeholder="State the reason for rejection…" required>{{ old('rejection_reason') }}</textarea>
                    @error('rejection_reason')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('rejectModal').classList.remove('open')">Cancel</button>
                <button type="submit" class="btn btn-danger">Confirm Rejection</button>
            </div>
        </form>
    </div>
</div>
@endif

</div>
@endsection

@push('scripts')
<script>
@error('rejection_reason')
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('rejectModal')?.classList.add('open');
});
@enderror

document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', e => { if (e.target === el) el.classList.remove('open'); });
});
</script>
@endpush

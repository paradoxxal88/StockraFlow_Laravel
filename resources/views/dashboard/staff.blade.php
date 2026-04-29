@extends('layouts.app')
@section('title', 'Dashboard')



@section('content')

{{-- Page title --}}
<div class="page-title-row">
    <h1 class="page-title">Dashboard</h1>
    @if($low_stock_count > 0)
        <a href="{{ route('inventory.low-stock') }}" class="low-stock-badge" style="text-decoration:none;">
            {{ $low_stock_count }} Low Stock
        </a>
    @endif
</div>

{{-- Stat cards --}}
<div class="stat-cards-row">
    <div class="stat-card">
        <div class="stat-card-label">Total Units</div>
        <div class="stat-card-value">{{ number_format($total_units) }}</div>
        <div class="stat-card-sub">units currently in stock</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Low Stock</div>
        <div class="stat-card-value warn">{{ $low_stock_count }}</div>
        <div class="stat-card-sub">items needing attention</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">My Open POs</div>
        <div class="stat-card-value">{{ $my_open_pos }}</div>
        <div class="stat-card-sub">draft / submitted / approved</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Pending Deliveries</div>
        <div class="stat-card-value">{{ $pending_deliveries }}</div>
        <div class="stat-card-sub">awaiting receipt</div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="quick-actions">
    <a href="{{ route('purchase-orders.create') }}" class="qa-card">
        <div class="qa-icon">
            <svg width="20" height="20" viewBox="0 0 24 24">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
        </div>
        <div>
            <div class="qa-label">Create PO</div>
            <div class="qa-sub">Raise a purchase order</div>
        </div>
    </a>
    <a href="{{ route('deliveries.create') }}" class="qa-card">
        <div class="qa-icon">
            <svg width="20" height="20" viewBox="0 0 24 24">
                <rect x="1" y="3" width="15" height="13" rx="1"/>
                <path d="M16 8h4l3 5v3h-7V8z"/>
                <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
            </svg>
        </div>
        <div>
            <div class="qa-label">Record Delivery</div>
            <div class="qa-sub">Log incoming stock</div>
        </div>
    </a>
    <button type="button" class="qa-card"
            data-modal-target="modalStockOut"
            data-product-id=""
            data-product-name="">
        <div class="qa-icon">
            <svg width="20" height="20" viewBox="0 0 24 24">
                <path d="M5 12h14"/><path d="M12 5l7 7-7 7"/>
            </svg>
        </div>
        <div>
            <div class="qa-label">Stock Out</div>
            <div class="qa-sub">Record stock removal</div>
        </div>
    </button>
</div>

{{-- Bottom row: activity + PO status --}}
<div class="bottom-row">

    {{-- My Recent Activity --}}
    <div class="panel">
        <div class="panel-header" style="display:flex;align-items:center;justify-content:space-between;">
            <div class="panel-title">My Recent Activity</div>
        </div>
        <div class="panel-divider"></div>
        <table class="activity-table">
            <thead>
                <tr>
                    <th>Part</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Qty</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentActivity as $m)
                <tr>
                    <td>{{ $m->product->name ?? '—' }}</td>
                    <td>{{ $m->user->name ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $m->type === 'in' ? 'b-in' : 'b-out' }}">
                            {{ strtoupper($m->type) }}
                        </span>
                    </td>
                    <td>{{ $m->quantity }}</td>
                    <td>{{ $m->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding:28px;text-align:center;color:rgba(255,255,255,0.4);font-family:'Space Grotesk',sans-serif;font-size:.78rem;">
                        No activity recorded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- My PO Status --}}
    <div class="panel">
        <div class="panel-header" style="display:flex;align-items:center;justify-content:space-between;">
            <div class="panel-title">My PO Status</div>
            <a href="{{ route('purchase-orders.index') }}" style="font-family:'Space Grotesk',sans-serif;font-size:.72rem;color:rgba(200,196,231,0.6);text-decoration:none;">View all</a>
        </div>
        <div class="panel-divider"></div>
        <div class="low-stock-list">
            @forelse($myPos as $po)
            @php
                $poBadge = match($po->status) {
                    'draft'     => 'b-draft',
                    'submitted' => 'b-submitted',
                    'approved'  => 'b-approved',
                    'rejected'  => 'b-rejected',
                    'received'  => 'b-received',
                    default     => 'b-draft',
                };
            @endphp
            <div class="ls-item">
                <div>
                    <div class="ls-name">{{ $po->po_number }}</div>
                    <div class="ls-cat">{{ $po->supplier->company_name ?? '—' }}</div>
                </div>
                <div>
                    <span class="badge {{ $poBadge }}">{{ ucfirst($po->status) }}</span>
                </div>
            </div>
            @empty
            <div class="ls-empty">No purchase orders yet.</div>
            @endforelse
        </div>
    </div>

</div>

{{-- ══════════ Stock Out Modal ══════════ --}}
<div id="modalStockOut" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-title">Record Stock Out</div>
        <div class="modal-sub" id="stockOutProductName">&nbsp;</div>
        <form method="POST" action="{{ route('stock-movements.store') }}">
            @csrf
            <input type="hidden" name="type" value="out">
            <input type="hidden" name="product_id" id="stockOutProductId">

            <label class="modal-label">Quantity</label>
            <input type="number" name="quantity" class="modal-input" min="1" placeholder="Enter quantity" required>

            <label class="modal-label">Reason</label>
            <select name="reason" class="modal-select" required>
                <option value="">— Select Reason —</option>
                <option value="customer_purchase">Customer Purchase</option>
                <option value="damaged_lost">Damaged / Lost</option>
            </select>

            <div class="modal-actions">
                <button type="button" class="btn-modal-cancel"
                        onclick="document.getElementById('modalStockOut').classList.remove('open')">
                    Cancel
                </button>
                <button type="submit" class="btn-modal-submit">Record Stock Out</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
feather.replace();
document.querySelectorAll('[data-modal-target="modalStockOut"]').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('stockOutProductId').value = btn.dataset.productId;
        document.getElementById('stockOutProductName').textContent = btn.dataset.productName || '';
        document.getElementById('modalStockOut').classList.add('open');
    });
});
document.getElementById('modalStockOut').addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('open');
});
</script>
@endpush

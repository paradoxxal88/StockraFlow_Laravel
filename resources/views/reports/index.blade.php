@extends('layouts.app')
@section('title', 'Reports')

@php
    /* Determine which tab to activate from request context */
    $activeTab = 'stock-levels';
    if (request()->hasAny(['po_status', 'supplier_id'])) $activeTab = 'po-history';
    if (request()->hasAny(['type', 'product_id']))       $activeTab = 'audit-trail';

    $maxStock = $stockByCategory->max('total_stock') ?: 1;
@endphp

@section('content')
<div class="reports-page">

{{-- Title row --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
    <h1 class="page-title">Reports</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('reports.export') }}" class="btn-add-parts">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                 style="margin-right:6px;">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
            </svg>
            Export CSV
        </a>
    @endif
</div>

{{-- Tab card --}}
<div class="report-card">

    {{-- Tab navigation --}}
    <div class="tab-nav">
        <button class="tab-btn {{ $activeTab === 'stock-levels' ? 'active' : '' }}"
                onclick="switchTab(event,'stock-levels')">Stock Levels</button>
        <button class="tab-btn {{ $activeTab === 'po-history'   ? 'active' : '' }}"
                onclick="switchTab(event,'po-history')">PO History</button>
        <button class="tab-btn {{ $activeTab === 'audit-trail'  ? 'active' : '' }}"
                onclick="switchTab(event,'audit-trail')">Audit Trail</button>
    </div>

    {{-- ══════════════════════════════
         TAB 1 — Stock Levels
    ══════════════════════════════ --}}
    <div id="stock-levels" class="tab-pane {{ $activeTab === 'stock-levels' ? 'active' : '' }}">

        {{-- Status summary chips --}}
        <div class="status-chips">
            <div class="status-chip">
                <div class="status-chip-val" style="color:#9CD465;">{{ $statusSummary['active'] }}</div>
                <div class="status-chip-lbl">Active</div>
            </div>
            <div class="status-chip">
                <div class="status-chip-val" style="color:#E8B931;">{{ $statusSummary['low_stock'] }}</div>
                <div class="status-chip-lbl">Low Stock</div>
            </div>
            <div class="status-chip">
                <div class="status-chip-val" style="color:#F5A0A0;">{{ $statusSummary['out_of_stock'] }}</div>
                <div class="status-chip-lbl">Out of Stock</div>
            </div>
        </div>

        {{-- Stock by category bar chart --}}
        <div style="font-family:'Audiowide',sans-serif;font-size:.78rem;color:#C8C4E7;margin-bottom:14px;">
            Stock by Category
        </div>
        <div class="bar-chart" style="margin-bottom:28px;">
            @forelse($stockByCategory as $cat)
            @php $pct = $maxStock > 0 ? round(($cat->total_stock / $maxStock) * 100) : 0; @endphp
            <div class="bar-row">
                <div class="bar-label" title="{{ $cat->name }}">{{ $cat->name }}</div>
                <div class="bar-track">
                    <div class="bar-fill" style="width:{{ $pct }}%;"></div>
                </div>
                <div class="bar-value">{{ number_format($cat->total_stock ?? 0) }}</div>
            </div>
            @empty
            <div style="font-family:'Space Grotesk',sans-serif;font-size:.78rem;color:rgba(200,196,231,0.4);padding:12px 0;">
                No categories found.
            </div>
            @endforelse
        </div>

        {{-- Low stock table --}}
        <div style="font-family:'Audiowide',sans-serif;font-size:.78rem;color:#C8C4E7;margin-bottom:14px;">
            Items Below Threshold
        </div>
        @if($lowStockTable->count())
        <table class="report-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Part Name</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Min Stock</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStockTable as $item)
                @php
                    $sBadge = $item->status === 'out_of_stock' ? 'b-out-stock' : 'b-low-stock';
                    $sText  = $item->status === 'out_of_stock' ? 'Out of Stock' : 'Low Stock';
                @endphp
                <tr>
                    <td style="color:rgba(200,196,231,0.7);">{{ $item->sku }}</td>
                    <td>{{ $item->name }}</td>
                    <td style="color:rgba(200,196,231,0.6);">{{ $item->category->name ?? '—' }}</td>
                    <td style="color:{{ $item->status === 'out_of_stock' ? '#F5A0A0' : '#E8B931' }};font-weight:700;">
                        {{ $item->stock }}
                    </td>
                    <td style="color:rgba(200,196,231,0.5);">{{ $item->min_stock }}</td>
                    <td><span class="badge {{ $sBadge }}">{{ $sText }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($lowStockTable->hasPages())
        <div class="report-pagination">
            <div class="report-pagination-info">
                Showing {{ $lowStockTable->firstItem() }}–{{ $lowStockTable->lastItem() }} of {{ $lowStockTable->total() }}
            </div>
            {{ $lowStockTable->appends(request()->query())->links() }}
        </div>
        @endif
        @else
        <div style="font-family:'Space Grotesk',sans-serif;font-size:.78rem;color:rgba(200,196,231,0.4);padding:20px 0;text-align:center;">
            No low-stock items.
        </div>
        @endif

    </div>{{-- /stock-levels --}}

    {{-- ══════════════════════════════
         TAB 2 — PO History
    ══════════════════════════════ --}}
    <div id="po-history" class="tab-pane {{ $activeTab === 'po-history' ? 'active' : '' }}">

        <form method="GET" action="{{ route('reports.index') }}" id="poHistoryFilter">
            <input type="hidden" name="_tab" value="po-history">
            <div class="filter-bar">
                <select name="po_status" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['draft','submitted','approved','rejected','received'] as $s)
                        <option value="{{ $s }}" {{ request('po_status') === $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
                <select name="supplier_id" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Suppliers</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}" {{ request('supplier_id') == $sup->id ? 'selected' : '' }}>
                            {{ $sup->company_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        <table class="report-table">
            <thead>
                <tr>
                    <th>PO Number</th>
                    <th>Supplier</th>
                    <th>Created By</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchaseOrders as $po)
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
                <tr>
                    <td style="color:#C8C4E7;font-weight:600;">{{ $po->po_number }}</td>
                    <td>{{ $po->supplier->company_name ?? '—' }}</td>
                    <td style="color:rgba(200,196,231,0.7);">{{ $po->createdBy->name ?? '—' }}</td>
                    <td style="color:#9CD465;font-weight:600;">&#8369;{{ number_format($po->total_amount, 2) }}</td>
                    <td><span class="badge {{ $poBadge }}">{{ ucfirst($po->status) }}</span></td>
                    <td style="color:rgba(200,196,231,0.6);">{{ $po->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:28px;color:rgba(200,196,231,0.4);">
                        No purchase orders found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($purchaseOrders->hasPages())
        <div class="report-pagination">
            <div class="report-pagination-info">
                Showing {{ $purchaseOrders->firstItem() }}–{{ $purchaseOrders->lastItem() }} of {{ $purchaseOrders->total() }}
            </div>
            {{ $purchaseOrders->appends(request()->query())->links() }}
        </div>
        @endif

    </div>{{-- /po-history --}}

    {{-- ══════════════════════════════
         TAB 3 — Audit Trail
    ══════════════════════════════ --}}
    <div id="audit-trail" class="tab-pane {{ $activeTab === 'audit-trail' ? 'active' : '' }}">

        <form method="GET" action="{{ route('reports.index') }}" id="auditTrailFilter">
            <input type="hidden" name="_tab" value="audit-trail">
            <div class="filter-bar">
                <select name="type" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Types</option>
                    <option value="in"  {{ request('type') === 'in'  ? 'selected' : '' }}>Stock In</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stock Out</option>
                </select>
                <select name="product_id" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Products</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>
                            {{ $prod->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        <table class="report-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Part</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Qty</th>
                    <th>Reason</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $m)
                <tr>
                    <td style="color:rgba(200,196,231,0.4);">{{ $m->id }}</td>
                    <td>{{ $m->product->name ?? '—' }}</td>
                    <td style="color:rgba(200,196,231,0.7);">{{ $m->user->name ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $m->type === 'in' ? 'b-in' : 'b-out' }}">
                            {{ strtoupper($m->type) }}
                        </span>
                    </td>
                    <td style="font-weight:700;">{{ $m->quantity }}</td>
                    <td style="color:rgba(200,196,231,0.6);">
                        {{ match($m->reason) {
                            'delivery'          => 'Delivery',
                            'customer_purchase' => 'Customer Purchase',
                            'damaged_lost'      => 'Damaged / Lost',
                            default             => ucfirst(str_replace('_', ' ', $m->reason ?? '—')),
                        } }}
                    </td>
                    <td style="color:rgba(200,196,231,0.5);">{{ $m->created_at->format('M d, Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:28px;color:rgba(200,196,231,0.4);">
                        No movements found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($movements->hasPages())
        <div class="report-pagination">
            <div class="report-pagination-info">
                Showing {{ $movements->firstItem() }}–{{ $movements->lastItem() }} of {{ $movements->total() }}
            </div>
            {{ $movements->appends(request()->query())->links() }}
        </div>
        @endif

    </div>{{-- /audit-trail --}}

</div>
</div>{{-- /reports-page --}}
@endsection

@push('scripts')
<script>
feather.replace();

function switchTab(event, tabId) {
    document.querySelectorAll('.tab-btn').forEach(b  => b.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    event.currentTarget.classList.add('active');
    document.getElementById(tabId).classList.add('active');
}

/* Restore tab from URL on page load (after pagination navigation) */
const tabParam = new URLSearchParams(window.location.search).get('_tab');
if (tabParam) {
    const btn = document.querySelector(`.tab-btn[onclick*="${tabParam}"]`);
    if (btn) btn.click();
}
</script>
@endpush

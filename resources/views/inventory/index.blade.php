@extends('layouts.app')
@section('title', 'Inventory')



@section('search-placeholder', 'Search inventory...')
@section('content')

{{-- Title row --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
    <h1 class="page-title">Inventory</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('products.create') }}" class="btn-add-parts">+ Add New Part</a>
    @endif
</div>

{{-- Stat chips --}}
<div class="stat-chips">
    <div class="stat-chip">
        <div class="chip-value">{{ $stats['total'] }}</div>
        <div class="chip-label">Total Parts</div>
    </div>
    <div class="stat-chip">
        <div class="chip-value c-active">{{ $stats['active'] }}</div>
        <div class="chip-label">Active</div>
    </div>
    <div class="stat-chip">
        <div class="chip-value c-low">{{ $stats['low_stock'] }}</div>
        <div class="chip-label">Low Stock</div>
    </div>
    <div class="stat-chip">
        <div class="chip-value c-out">{{ $stats['out_of_stock'] }}</div>
        <div class="chip-label">Out of Stock</div>
    </div>
</div>

{{-- Filter bar --}}
<form method="GET" action="{{ route('inventory.index') }}" id="filterForm">
    <div class="filter-bar">
        <select name="category_id" class="filter-select" onchange="this.form.submit()">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="active"       {{ request('status') === 'active'       ? 'selected' : '' }}>Active</option>
            <option value="low_stock"    {{ request('status') === 'low_stock'    ? 'selected' : '' }}>Low Stock</option>
            <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
        </select>
    </div>
</form>

{{-- Table card --}}
<div class="table-card">

    <div class="table-header-bar" style="grid-template-columns:100px 1fr 140px 80px 110px 130px 120px;">
        <span style="font-family:'Audiowide',sans-serif;">SKU</span>
        <span style="font-family:'Audiowide',sans-serif;">Part Name</span>
        <span style="font-family:'Audiowide',sans-serif;">Category</span>
        <span style="font-family:'Audiowide',sans-serif;">Stock</span>
        <span style="font-family:'Audiowide',sans-serif;">Price</span>
        <span style="font-family:'Audiowide',sans-serif;">Status</span>
        <span style="font-family:'Audiowide',sans-serif;">Actions</span>
    </div>

    <div class="table-divider"></div>

    <div class="table-body">
        @forelse($products as $product)
        @php
            $rowClass   = $product->status !== 'active' ? 'row-warning' : '';
            $stockClass = match($product->status) {
                'low_stock'    => 'stock-low',
                'out_of_stock' => 'stock-zero',
                default        => 'stock-ok',
            };
            $badgeClass = match($product->status) {
                'low_stock'    => 'b-low-stock',
                'out_of_stock' => 'b-out-stock',
                default        => 'b-active',
            };
            $badgeText  = match($product->status) {
                'low_stock'    => 'Low Stock',
                'out_of_stock' => 'Out of Stock',
                default        => 'Active',
            };
        @endphp
        <div class="table-row {{ $rowClass }}"
             style="grid-template-columns:100px 1fr 140px 80px 110px 130px 120px;">
            <span class="sku">{{ $product->sku }}</span>
            <span class="part-name">{{ $product->name }}</span>
            <span class="category">{{ $product->category->name ?? '—' }}</span>
            <span class="stock {{ $stockClass }}">{{ $product->stock }}</span>
            <span class="price">&#8369;{{ number_format($product->unit_price, 2) }}</span>
            <span><span class="badge {{ $badgeClass }}">{{ $badgeText }}</span></span>
            <div class="actions-cell">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('products.edit', $product->id) }}" class="action-btn edit" title="Edit">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                             stroke="#85B7EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </a>
                    <button type="button" class="action-btn trash" title="Delete"
                            data-delete-url="{{ route('products.destroy', $product->id) }}"
                            data-item-name="{{ $product->name }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                             stroke="#861616" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6"/><path d="M14 11v6"/>
                            <path d="M9 6V4h6v2"/>
                        </svg>
                    </button>
                @else
                    @if($product->stock > 0)
                        <button type="button" class="btn-stock-out"
                                data-modal-target="modalStockOut"
                                data-product-id="{{ $product->id }}"
                                data-product-stock="{{ $product->stock }}"
                                data-product-name="{{ $product->name }}">
                            Stock Out
                        </button>
                    @else
                        <span style="color:rgba(200,196,231,0.50);font-family:'Space Grotesk',sans-serif;font-size:12px;">—</span>
                    @endif
                @endif
            </div>
        </div>
        @empty
        <div class="table-empty">No products found matching your filters.</div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
    <div class="pagination-bar">
        <div class="pagination-info">
            Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }}
        </div>
        <div class="pagination-pages">
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
    @endif

</div>{{-- /table-card --}}

<div class="modal-overlay" id="stockOutModal">
    <div class="modal-box" style="max-width: 400px;">
        <div class="modal-header">
            <h2>Record Stock Out</h2>
            <button type="button" class="btn-close-modal" onclick="document.getElementById('stockOutModal').classList.remove('open')">
                <i data-feather="x"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('stock-movements.store') }}" onsubmit="if(!this.checkValidity()) return false; const btn = this.querySelector('.btn-save'); btn.disabled = true; btn.textContent = 'Processing...';">
            @csrf
            <input type="hidden" name="type" value="out">
            <input type="hidden" name="product_id" id="stockOutProductId">

            <div id="stockOutProductName" style="margin-bottom: 20px; color: #C8C4E7; font-family: 'Space Grotesk', sans-serif; font-size: 14px; font-weight: 700;">&nbsp;</div>

            <div class="modal-form-group">
                <label>Quantity</label>
                <input type="number" name="quantity" id="stockOutQty" min="1" step="1" placeholder="Enter quantity" required>
            </div>

            <div class="modal-form-group">
                <label>Reason</label>
                <select name="reason" required>
                    <option value="">— Select Reason —</option>
                    <option value="customer_purchase">Customer Purchase</option>
                    <option value="damaged_lost">Damaged / Lost</option>
                </select>
            </div>

            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" class="btn-cancel" onclick="document.getElementById('stockOutModal').classList.remove('open')" style="padding: 10px 18px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff; font-family: 'Space Grotesk', sans-serif; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" class="btn-save" style="padding: 10px 18px; background: #A32D2D; border: none; border-radius: 8px; color: #fff; font-family: 'Space Grotesk', sans-serif; font-weight: 700; cursor: pointer;">
                    Record Stock Out
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
feather.replace();
document.querySelectorAll('.btn-stock-out').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('stockOutProductId').value = btn.dataset.productId;
        document.getElementById('stockOutProductName').textContent = btn.dataset.productName;
        document.getElementById('stockOutQty').max = btn.dataset.productStock;
        document.getElementById('stockOutModal').classList.add('open');
        feather.replace(); // refresh icons just in case
    });
});
</script>
@endpush

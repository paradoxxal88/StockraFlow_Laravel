@extends('layouts.app')
@section('title', 'Low Stock Alert')



@section('content')

{{-- Warning banner --}}
<div class="warn-banner">
    <svg width="18" height="18" viewBox="0 0 24 24">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/>
        <line x1="12" y1="17" x2="12.01" y2="17"/>
    </svg>
    Parts below minimum stock threshold.
    @if($products->total() > 0)
        &nbsp;({{ $products->total() }} {{ Str::plural('item', $products->total()) }})
    @endif
</div>

{{-- Title row --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
    <h1 class="page-title">Low Stock Alert</h1>
    <a href="{{ route('inventory.index') }}"
       style="font-family:'Space Grotesk',sans-serif;font-size:.78rem;color:rgba(200,196,231,0.6);text-decoration:none;">
        ← Back to Inventory
    </a>
</div>


{{-- Table card --}}
<div class="table-card">

    <div class="table-header-bar ls-grid">
        <span style="font-family:'Audiowide',sans-serif;">SKU</span>
        <span style="font-family:'Audiowide',sans-serif;">Part Name</span>
        <span style="font-family:'Audiowide',sans-serif;">Category</span>
        <span style="font-family:'Audiowide',sans-serif;">Stock</span>
        <span style="font-family:'Audiowide',sans-serif;">Min Threshold</span>
        <span style="font-family:'Audiowide',sans-serif;">Status</span>
        <span style="font-family:'Audiowide',sans-serif;">Actions</span>
    </div>

    <div class="table-divider"></div>

    <div class="table-body">
        @forelse($products as $product)
        @php
            $stockColor = $product->status === 'out_of_stock' ? '#F5A0A0' : '#E8B931';
            $badgeClass = $product->status === 'out_of_stock' ? 'b-out-stock' : 'b-low-stock';
            $badgeText  = $product->status === 'out_of_stock' ? 'Out of Stock' : 'Low Stock';
        @endphp
        <div class="table-row ls-grid row-warning">
            <span class="sku">{{ $product->sku }}</span>
            <span class="part-name">{{ $product->name }}</span>
            <span class="category">{{ $product->category->name ?? '—' }}</span>
            <span class="stock" style="color:{{ $stockColor }};font-family:'Space Grotesk',sans-serif;font-size:10px;font-weight:700;">
                {{ $product->stock }}
            </span>
            <span style="color:rgba(200,196,231,0.55);font-family:'Space Grotesk',sans-serif;font-size:10px;">
                {{ $product->min_stock }}
            </span>
            <span><span class="badge {{ $badgeClass }}">{{ $badgeText }}</span></span>
            <div class="actions-cell">
                <a href="{{ route('purchase-orders.create', ['product_id' => $product->id]) }}"
                   class="btn-reorder" title="Create Purchase Order">
                    <svg width="12" height="12" viewBox="0 0 24 24">
                        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                    Reorder
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('products.edit', $product->id) }}" class="action-btn edit" title="Edit" style="margin-left:4px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                             stroke="#85B7EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </a>
                @endif
            </div>
        </div>
        @empty
        <div class="table-empty">No low stock or out of stock products found.</div>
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

@endsection

@push('scripts')
<script>feather.replace();</script>
@endpush

@extends('layouts.app')

@section('title', 'Delivery — DEL-' . str_pad($delivery->id, 4, '0', STR_PAD_LEFT))

@section('content')
<div class="show-page">
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('deliveries.index') }}" class="btn-back">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            Deliveries
        </a>
        <h1 class="page-title">DEL-{{ str_pad($delivery->id, 4, '0', STR_PAD_LEFT) }}</h1>
        <span class="badge badge-{{ $delivery->status }}">{{ ucfirst($delivery->status) }}</span>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="show-layout">

    {{-- LEFT: Delivery details --}}
    <div class="show-main">

        {{-- Meta --}}
        <div class="card mb-4">
            <div class="card-header"><span class="card-title">Delivery Details</span></div>
            <div class="card-body">
                <div class="meta-grid">
                    <div class="meta-item">
                        <div class="meta-label">Delivery ID</div>
                        <div class="meta-value po-number">DEL-{{ str_pad($delivery->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">PO Reference</div>
                        <div class="meta-value">
                            <a href="{{ route('purchase-orders.show', $delivery->purchaseOrder) }}" class="link-subtle">
                                {{ $delivery->purchaseOrder->po_number }}
                            </a>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Supplier</div>
                        <div class="meta-value">{{ $delivery->purchaseOrder->supplier->company_name }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Received By</div>
                        <div class="meta-value">{{ $delivery->receivedBy->name }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Delivered At</div>
                        <div class="meta-value">{{ \Carbon\Carbon::parse($delivery->delivered_at)->format('M d, Y h:i A') }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Status</div>
                        <div class="meta-value"><span class="badge badge-{{ $delivery->status }}">{{ ucfirst($delivery->status) }}</span></div>
                    </div>
                    @if($delivery->notes)
                    <div class="meta-item meta-full">
                        <div class="meta-label">Notes</div>
                        <div class="meta-value">{{ $delivery->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Partial delivery banner --}}
        @if($delivery->status === 'partial')
        <div class="alert alert-warning mb-4">
            Partial delivery — some items were not fully received. Remaining quantities are still outstanding.
        </div>
        @endif

        {{-- Line Items --}}
        <div class="card">
            <div class="card-header"><span class="card-title">Received Items</span></div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Part</th>
                        <th>SKU</th>
                        <th>Ordered</th>
                        <th>Received</th>
                        <th>Remaining</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($delivery->items as $item)
                    @php
                        $poItem    = $item->purchaseOrderItem;
                        $orderedQty = $poItem->quantity ?? 0;
                        $remaining = $orderedQty - $item->received_qty;
                    @endphp
                    <tr>
                        <td>{{ $poItem->product->name ?? '—' }}</td>
                        <td class="text-muted">{{ $poItem->product->sku ?? '—' }}</td>
                        <td>{{ $orderedQty }}</td>
                        <td><strong>{{ $item->received_qty }}</strong></td>
                        <td class="{{ $remaining > 0 ? 'text-warning' : 'text-muted' }}">{{ $remaining }}</td>
                        <td>
                            @if($remaining === 0)
                                <span class="badge badge-received">Full</span>
                            @else
                                <span class="badge badge-partial">Partial</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="2" class="text-right"><strong>Totals</strong></td>
                        <td><strong>{{ $delivery->items->sum(fn($i) => $i->purchaseOrderItem->quantity ?? 0) }}</strong></td>
                        <td><strong>{{ $delivery->items->sum('received_qty') }}</strong></td>
                        @php $totalOrdered = $delivery->items->sum(fn($i) => $i->purchaseOrderItem->quantity ?? 0); $totalReceived = $delivery->items->sum('received_qty'); @endphp
                        <td class="{{ $totalOrdered - $totalReceived > 0 ? 'text-warning' : 'text-muted' }}">
                            <strong>{{ $totalOrdered - $totalReceived }}</strong>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

    {{-- RIGHT: Summary --}}
    <div class="show-aside">

        <div class="card mb-4">
            <div class="card-header"><span class="card-title">Summary</span></div>
            <div class="card-body">
                <div class="summary-row">
                    <span class="summary-label">Line Items</span>
                    <span class="summary-value">{{ $delivery->items->count() }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Total Ordered</span>
                    <span class="summary-value">{{ $delivery->items->sum(fn($i) => $i->purchaseOrderItem->quantity ?? 0) }} units</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Total Received</span>
                    @php $totOrd = $delivery->items->sum(fn($i) => $i->purchaseOrderItem->quantity ?? 0); @endphp
                    <span class="summary-value" style="{{ $delivery->items->sum('received_qty') < $totOrd ? 'color:#E8B931' : '' }}">
                        {{ $delivery->items->sum('received_qty') }} units
                    </span>
                </div>
                <hr class="summary-divider"/>
                <div class="summary-row">
                    <span class="summary-label">Delivery Status</span>
                    <span class="summary-value"><span class="badge badge-{{ $delivery->status }}">{{ ucfirst($delivery->status) }}</span></span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">PO Status</span>
                    <span class="summary-value"><span class="badge badge-{{ $delivery->purchaseOrder->status }}">{{ ucfirst($delivery->purchaseOrder->status) }}</span></span>
                </div>
            </div>
        </div>

        {{-- Link back to PO --}}
        <div class="card">
            <div class="card-header"><span class="card-title">Linked PO</span></div>
            <div class="card-body">
                <div class="summary-row">
                    <span class="summary-label">PO Number</span>
                    <span class="summary-value po-number">{{ $delivery->purchaseOrder->po_number }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Supplier</span>
                    <span class="summary-value">{{ $delivery->purchaseOrder->supplier->company_name }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">PO Total</span>
                    <span class="summary-value">₱{{ number_format($delivery->purchaseOrder->total_amount, 2) }}</span>
                </div>
                <div style="margin-top:12px;">
                    <a href="{{ route('purchase-orders.show', $delivery->purchaseOrder) }}" class="btn btn-secondary btn-sm" style="width:100%;text-align:center;">
                        View Purchase Order
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
</div>
</div>
@endsection

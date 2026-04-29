@extends('layouts.app')
@section('title', 'Admin Dashboard')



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
        <div class="stat-card-label">Pending POs</div>
        <div class="stat-card-value">{{ $pending_pos }}</div>
        <div class="stat-card-sub">awaiting approval</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-label">Total Users</div>
        <div class="stat-card-value">{{ $total_users }}</div>
        <div class="stat-card-sub">registered accounts</div>
    </div>
</div>

{{-- Bottom panels --}}
<div class="bottom-row">

    {{-- Recent Activity --}}
    <div class="panel">
        <div class="panel-header" style="display:flex;align-items:center;justify-content:space-between;">
            <div class="panel-title">Recent Activity</div>
            <a href="{{ route('reports.index') }}" style="font-family:'Space Grotesk',sans-serif;font-size:.72rem;color:rgba(200,196,231,0.6);text-decoration:none;">View all</a>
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
                        No recent activity.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Low Stock panel --}}
    <div class="panel">
        <div class="panel-header" style="display:flex;align-items:center;justify-content:space-between;">
            <div class="panel-title">Low Stock</div>
            <a href="{{ route('inventory.low-stock') }}" style="font-family:'Space Grotesk',sans-serif;font-size:.72rem;color:rgba(200,196,231,0.6);text-decoration:none;">View all</a>
        </div>
        <div class="panel-divider"></div>
        <div class="low-stock-list">
            @forelse($lowStockItems as $item)
            <div class="ls-item">
                <div>
                    <div class="ls-name">{{ $item->name }}</div>
                    <div class="ls-cat">{{ $item->category->name ?? '—' }}</div>
                </div>
                <div style="text-align:right;">
                    <div class="ls-qty {{ $item->stock === 0 ? 'ls-qty-zero' : 'ls-qty-low' }}">
                        {{ $item->stock }}
                    </div>
                    <div class="ls-min">min {{ $item->min_stock }}</div>
                </div>
            </div>
            @empty
            <div class="ls-empty">All stock levels are healthy.</div>
            @endforelse
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>feather.replace();</script>
@endpush

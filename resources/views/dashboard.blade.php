@extends('layouts.app')

@section('title', 'Dashboard Overview')

@section('content')

{{-- Page title --}}
<div class="page-title-row">
  <h1 class="page-title">Dashboard Overview</h1>
  @if($data['low_stock'] > 0)
    <span class="low-stock-badge">{{ $data['low_stock'] }} low stocks!!</span>
  @endif
</div>

{{-- Stat Cards --}}
<div class="stat-cards-row">

  <div class="stat-card">
    <div class="stat-card-label">Total Units</div>
    <div class="stat-card-value">{{ number_format(\App\Models\Product::sum('stock')) }}</div>
    <div class="stat-card-sub">Across all categories</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-label">Low Stock</div>
    <div class="stat-card-value warn">{{ $data['low_stock'] }}{{ $data['low_stock'] > 0 ? '!!!' : '' }}</div>
    <div class="stat-card-sub">Below threshold</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-label">Pending POs</div>
    <div class="stat-card-value">{{ $data['pending_pos'] }}</div>
    <div class="stat-card-sub">Pending / Approved</div>
  </div>

  <div class="stat-card">
    <div class="stat-card-label">
      @if(auth()->user()->role === 'admin') Total Users @else Pending Deliveries @endif
    </div>
    <div class="stat-card-value">{{ $data['total_users'] }}</div>
    <div class="stat-card-sub">
      @if(auth()->user()->role === 'admin') Staff + Admin @else Ready to receive @endif
    </div>
  </div>

</div>

{{-- Bottom Row --}}
<div class="bottom-row">

  {{-- Recent Activity --}}
  <div class="panel">
    <div class="panel-header">
      <div class="panel-title">Recent Activity</div>
    </div>
    <div class="panel-divider"></div>
    <table class="activity-table">
      <thead>
        <tr>
          <th>Part</th>
          <th>Action</th>
          <th>Qty</th>
          <th>User</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
        @forelse($data['recent_movements'] as $movement)
        <tr>
          <td>{{ $movement->product->name }}</td>
          <td><span class="{{ $movement->type === 'in' ? 'act-in' : 'act-out' }}">{{ strtoupper($movement->type) }}</span></td>
          <td>{{ $movement->quantity }}</td>
          <td>{{ $movement->user->username }}</td>
          <td>{{ $movement->created_at->format('H:i') }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="5" style="text-align:center; color:rgba(255,255,255,0.4); padding:28px; font-size:.78rem;">
            No activity yet.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Low Stock Parts --}}
  <div class="panel">
    <div class="panel-header">
      <div class="panel-title">Low Stock Parts</div>
    </div>
    <div class="panel-divider"></div>
    <div class="low-stock-list">
      @forelse($data['low_stock_items'] as $item)
      <div class="ls-item">
        <div>
          <div class="ls-name">{{ $item->name }}</div>
          <div class="ls-cat">{{ $item->category->name }}</div>
        </div>
        <div>
          <div class="ls-qty {{ $item->stock === 0 ? 'ls-qty-zero' : 'ls-qty-low' }}">{{ $item->stock }}</div>
          <div class="ls-min">min: {{ $item->min_stock }}</div>
        </div>
      </div>
      @empty
      <div class="ls-empty">All stock levels healthy.</div>
      @endforelse
    </div>
  </div>

</div>

@endsection

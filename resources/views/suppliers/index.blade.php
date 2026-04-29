@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')
<div class="suppliers-index-page">

<div style="display:flex; align-items:center; justify-content:space-between;">
  <h1 class="page-title">Suppliers</h1>
  <button type="button" class="btn-add-parts" data-modal="modalCreateSupplier">
    + Add Supplier
  </button>
</div>

{{-- Stat cards --}}
<div class="stat-cards-row">
  <div class="stat-card">
    <div class="stat-card-label">Total Suppliers</div>
    <div class="stat-card-value">{{ $stats['total'] ?? 0 }}</div>
    <div style="font-family: 'Space Grotesk', sans-serif; font-size: 12px; color: rgba(200,196,231,0.65); margin-top: 4px;">Registered</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Active</div>
    <div class="stat-card-value" style="color: #9CD465;">{{ $stats['active'] ?? 0 }}</div>
    <div style="font-family: 'Space Grotesk', sans-serif; font-size: 12px; color: rgba(200,196,231,0.65); margin-top: 4px;">With linked products</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Total POs Issued</div>
    <div class="stat-card-value">{{ $stats['total_pos'] ?? 0 }}</div>
    <div style="font-family: 'Space Grotesk', sans-serif; font-size: 12px; color: rgba(200,196,231,0.65); margin-top: 4px;">Across all</div>
  </div>
</div>

{{-- Table card --}}
<div class="table-card">
  <table class="supplier-table">
    <thead>
      <tr>
        <th></th>
        <th>Company</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Products</th>
        <th>POs</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($suppliers as $supplier)
      @php
        $initials = strtoupper(substr($supplier->company_name, 0, 1)) . strtoupper(substr(explode(' ', $supplier->company_name)[1] ?? '', 0, 1));
      @endphp
      <tr>
        <td>
          <div class="supplier-avatar">{{ $initials }}</div>
        </td>
        <td style="color: #C8C4E7; font-weight: 600;">{{ $supplier->company_name }}</td>
        <td>{{ $supplier->contact_name }}</td>
        <td style="color: rgba(200,196,231,0.7);">{{ $supplier->email }}</td>
        <td>
          <span style="color: rgba(200,196,231,0.7); font-size: 12px;">
            {{ $supplier->products->count() }} product{{ $supplier->products->count() !== 1 ? 's' : '' }}
          </span>
        </td>
        <td style="color: #9CD465; font-weight: 600;">{{ $supplier->purchase_orders_count }}</td>
        <td>
          @if($supplier->status === 'active')
          <span style="color: #9CD465; font-weight: 600;">Active</span>
          @else
          <span style="color: rgba(200,196,231,0.5); font-weight: 600;">Inactive</span>
          @endif
        </td>
        <td>
          <div class="actions-cell">
            <button type="button" class="action-btn edit" title="Edit"
                    data-bs-toggle="modal" data-bs-target="#editSupplierModal{{ $supplier->id }}">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#85B7EB" stroke-width="2">
                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
              </svg>
            </button>
            <button type="button" class="action-btn delete" title="Delete"
                    data-delete-url="{{ route('suppliers.destroy', $supplier->id) }}"
                    data-item-name="{{ $supplier->company_name }}">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F5A0A0" stroke-width="2">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                <line x1="10" y1="11" x2="10" y2="17"/>
                <line x1="14" y1="11" x2="14" y2="17"/>
              </svg>
            </button>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="8" class="table-empty">No suppliers found.</td>
      </tr>
      @endforelse
    </tbody>
  </table>

  @if($suppliers->hasPages())
  <div class="pagination-bar">
    <div class="pagination-info">
      Showing {{ $suppliers->firstItem() }}–{{ $suppliers->lastItem() }} of {{ $suppliers->total() }} results
    </div>
    <div class="pagination-pages">
      {{ $suppliers->appends(request()->query())->links() }}
    </div>
  </div>
  @endif
</div>

{{-- Include modals --}}
@include('modals.supplier-edit')
@include('components.modals.create-modals')

</div>
@endsection
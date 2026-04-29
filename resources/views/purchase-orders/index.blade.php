@extends('layouts.app')

@section('title', 'Purchase Orders')
@section('search-placeholder', 'Search purchase orders...')

@section('content')
<div class="po-index-page">

{{-- Title row --}}
<div style="display:flex; align-items:center; justify-content:space-between;">
  <h1 class="page-title">Purchase Orders</h1>
  <a href="{{ route('purchase-orders.create') }}" class="btn-add-parts">+ Create PO</a>
</div>

{{-- Stat cards --}}
<div class="stat-cards-row">
  <div class="stat-card">
    <div class="stat-card-label">Total POs</div>
    <div class="stat-card-value">{{ $stats['total'] }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Pending Approval</div>
    <div class="stat-card-value warn">{{ $stats['pending'] }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Approved</div>
    <div class="stat-card-value" style="color:#9CD465;">{{ $stats['approved'] }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Received</div>
    <div class="stat-card-value">{{ $stats['received'] }}</div>
  </div>
</div>

{{-- Status filter --}}
<form method="GET" action="{{ route('purchase-orders.index') }}" id="poFilter">
  <div class="filter-row">
    <select class="filter-select" name="status"
            onchange="document.getElementById('poFilter').submit()">
      <option value="">All Status</option>
      <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Draft</option>
      <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
      <option value="approved"  {{ request('status') === 'approved'  ? 'selected' : '' }}>Approved</option>
      <option value="rejected"  {{ request('status') === 'rejected'  ? 'selected' : '' }}>Rejected</option>
      <option value="received"  {{ request('status') === 'received'  ? 'selected' : '' }}>Received</option>
    </select>
  </div>
</form>

{{-- Table card --}}
<div class="table-card">
  <table class="po-table">
    <thead>
      <tr>
        <th>PO Number</th>
        <th>Supplier</th>
        <th>Date</th>
        <th>Total</th>
        <th>Status</th>
        <th>Workflow</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($pos as $po)
      @php
        $statusClass = match($po->status) {
          'draft'     => 'po-status-draft',
          'submitted' => 'po-status-submitted',
          'approved'  => 'po-status-approved',
          'rejected'  => 'po-status-rejected',
          'received'  => 'po-status-received',
          default     => '',
        };
        // Rejected POs stalled at the Submitted stage
        $activeStep  = $po->status === 'rejected' ? 'submitted' : $po->status;
        $wfSteps     = ['draft' => 'Draft', 'submitted' => 'Submitted', 'approved' => 'Approved', 'received' => 'Received'];
      @endphp
      <tr>
        <td style="color:#C8C4E7;">{{ $po->po_number }}</td>
        <td>{{ $po->supplier->company_name }}</td>
        <td>{{ $po->created_at->format('M d') }}</td>
        <td style="color:#9CD465;">₱{{ number_format($po->total_amount, 2) }}</td>
        <td class="{{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $po->status)) }}</td>
        <td>
          @foreach($wfSteps as $key => $label)
            <span class="wf-step {{ $activeStep === $key ? 'wf-active' : '' }}">{{ $label }}</span>
            @if(!$loop->last)<span class="wf-sep">›</span>@endif
          @endforeach
        </td>
        <td>
          <div class="actions-cell">
            <button type="button" class="action-btn view" title="View"
                    data-bs-toggle="modal" data-bs-target="#viewPOModal{{ $po->id }}">
              <svg width="15" height="15" viewBox="0 0 24 24">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
            @if($po->status === 'submitted' && auth()->user()->role === 'admin')
              <button type="button" class="action-btn approve" title="Approve"
                      data-bs-toggle="modal" data-bs-target="#approvePOModal{{ $po->id }}">
                <svg width="15" height="15" viewBox="0 0 24 24">
                  <polyline points="20 6 9 17 4 12"/>
                </svg>
              </button>
              <button type="button" class="action-btn reject" title="Reject"
                      data-bs-toggle="modal" data-bs-target="#rejectPOModal{{ $po->id }}">
                <svg width="15" height="15" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10"/>
                  <line x1="15" y1="9" x2="9" y2="15"/>
                  <line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
              </button>
            @endif
            @if($po->status === 'draft' && $po->created_by === auth()->id())
              <a href="{{ route('purchase-orders.edit', $po->id) }}" class="action-btn edit" title="Edit">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#85B7EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                  <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
              </a>
              <button type="button" class="action-btn reject" title="Delete"
                      data-delete-url="{{ route('purchase-orders.destroy', $po->id) }}"
                      data-item-name="Draft PO {{ $po->po_number }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F5A0A0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="3 6 5 6 21 6"/>
                  <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                  <path d="M10 11v6"/><path d="M14 11v6"/>
                  <path d="M9 6V4h6v2"/>
                </svg>
              </button>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="7" class="table-empty">No purchase orders found.</td>
      </tr>
      @endforelse
    </tbody>
  </table>

  @if($pos->hasPages())
  <div class="pagination-bar">
    <div class="pagination-info">
      Showing {{ $pos->firstItem() }}–{{ $pos->lastItem() }} of {{ $pos->total() }} results
    </div>
    <div class="pagination-pages">
      {{ $pos->appends(request()->query())->links() }}
    </div>
  </div>
  @endif
</div>{{-- /table-card --}}

{{-- ── MODALS (rendered outside table for clean DOM) ── --}}

@foreach($pos as $po)

  {{-- VIEW PO MODAL --}}
  <div class="modal fade" id="viewPOModal{{ $po->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">{{ $po->po_number }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

          {{-- PO Details --}}
          <div class="view-po-section">
            <div class="view-po-section-title">PO Details</div>
            <div class="view-po-field">
              <span class="view-po-label">Supplier</span>
              <span class="view-po-value">{{ $po->supplier->company_name }}</span>
            </div>
            <div class="view-po-field">
              <span class="view-po-label">Created By</span>
              <span class="view-po-value">{{ $po->createdBy->name }}</span>
            </div>
            <div class="view-po-field">
              <span class="view-po-label">Date</span>
              <span class="view-po-value">{{ $po->created_at->format('M d, Y') }}</span>
            </div>
            @if($po->notes)
            <div class="view-po-field">
              <span class="view-po-label">Notes</span>
              <span class="view-po-value">{{ $po->notes }}</span>
            </div>
            @endif
          </div>

          {{-- Line Items --}}
          <div class="view-po-section">
            <div class="view-po-section-title">Line Items</div>
            <table class="view-po-table">
              <thead>
                <tr>
                  <th>Part</th>
                  <th>Qty</th>
                  <th>Unit Price</th>
                  <th style="text-align: right;">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                @forelse($po->items as $item)
                <tr>
                  <td>{{ $item->product->name }}</td>
                  <td>{{ $item->quantity }}</td>
                  <td>₱{{ number_format($item->unit_price, 2) }}</td>
                  <td style="text-align: right;">₱{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                </tr>
                @empty
                <tr>
                  <td colspan="4" style="text-align: center; color: rgba(200,196,231,0.5);">No items</td>
                </tr>
                @endforelse
              </tbody>
            </table>
            <div class="view-po-total">
              <div class="view-po-total-label">Total Amount</div>
              <div class="view-po-total-value">₱{{ number_format($po->total_amount, 2) }}</div>
            </div>
          </div>

          {{-- Workflow Status --}}
          <div class="view-po-section">
            <div class="view-po-section-title">Workflow Status</div>
            <div class="view-po-field">
              <span class="view-po-label">Current Status</span>
              <span class="view-po-value">{{ ucfirst(str_replace('_', ' ', $po->status)) }}</span>
            </div>
            @if($po->status === 'approved')
            <div class="view-po-field">
              <span class="view-po-label">Approved By</span>
              <span class="view-po-value">{{ $po->approvedBy?->name ?? 'N/A' }}</span>
            </div>
            <div class="view-po-field">
              <span class="view-po-label">Approved At</span>
              <span class="view-po-value">{{ $po->approved_at?->format('M d, Y H:i') ?? 'N/A' }}</span>
            </div>
            @elseif($po->status === 'rejected')
            <div class="view-po-field">
              <span class="view-po-label">Rejected By</span>
              <span class="view-po-value">{{ $po->approvedBy?->name ?? 'N/A' }}</span>
            </div>
            <div class="view-po-field">
              <span class="view-po-label">Rejection Reason</span>
              <span class="view-po-value" style="color: #F5A0A0;">{{ $po->rejection_reason }}</span>
            </div>
            @elseif($po->status === 'received')
            <div class="view-po-field">
              <span class="view-po-label">Received At</span>
              <span class="view-po-value">{{ $po->received_at?->format('M d, Y') ?? 'N/A' }}</span>
            </div>
            @endif
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>{{-- /viewPOModal --}}

  {{-- APPROVE PO MODAL --}}
  @if($po->status === 'submitted' && auth()->user()->role === 'admin')
  <div class="modal fade" id="approvePOModal{{ $po->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Approve {{ $po->po_number }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('purchase-orders.approve', $po->id) }}">
          @csrf
          @method('PATCH')
          <div class="modal-body">
            <p style="font-family: 'Space Grotesk', sans-serif; font-size: .85rem; color: rgba(200,196,231,0.8); margin: 0;">
              Approve this purchase order from <strong>{{ $po->supplier->company_name }}</strong> for <strong style="color: #9CD465;">₱{{ number_format($po->total_amount, 2) }}</strong>?
            </p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn-modal-approve">Approve PO</button>
          </div>
        </form>
      </div>
    </div>
  </div>{{-- /approvePOModal --}}
  @endif

  {{-- REJECT PO MODAL --}}
  @if($po->status === 'submitted' && auth()->user()->role === 'admin')
  <div class="modal fade" id="rejectPOModal{{ $po->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Reject {{ $po->po_number }}</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('purchase-orders.reject', $po->id) }}">
          @csrf
          @method('PATCH')
          <div class="modal-body">
            <label class="modal-label">
              Rejection Reason <span style="color: #F5A0A0;">*</span>
            </label>
            <textarea name="rejection_reason" class="modal-textarea"
                      rows="5" required
                      placeholder="Enter reason for rejection..."></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn-modal-reject">Reject PO</button>
          </div>
        </form>
      </div>
    </div>
  </div>{{-- /rejectPOModal --}}
  @endif

@endforeach

@endsection
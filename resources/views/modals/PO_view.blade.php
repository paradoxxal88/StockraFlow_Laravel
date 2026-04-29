{{-- resources/views/modals/po-view.blade.php --}}
{{-- PO View modal — triggered from PO list --}}
{{-- Usage: @include('modals.po-view') in purchase-orders/index.blade.php --}}

@foreach($pos as $po)
<div class="modal fade" id="viewPOModal{{ $po->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background: #27255D; border: 1.5px solid #6B5FBF; border-radius: 14px;">
      <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
        <h5 class="modal-title" style="font-family: 'Audiowide', sans-serif; font-size: .95rem; margin: 0;">
          {{ $po->po_number }}
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding: 20px;">

        {{-- PO Details --}}
        <div style="margin-bottom: 20px;">
          <div style="font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 12px;">
            PO Details
          </div>
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; margin-bottom: 8px; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
            <span style="color: rgba(200,196,231,0.6);">Supplier</span>
            <span style="color: #fff; font-weight: 600;">{{ $po->supplier->company_name }}</span>
          </div>
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; margin-bottom: 8px; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
            <span style="color: rgba(200,196,231,0.6);">Created By</span>
            <span style="color: #fff; font-weight: 600;">{{ $po->createdBy->name }}</span>
          </div>
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; margin-bottom: 8px; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
            <span style="color: rgba(200,196,231,0.6);">Date</span>
            <span style="color: #fff; font-weight: 600;">{{ $po->created_at->format('M d, Y') }}</span>
          </div>
          @if($po->notes)
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; padding: 8px 0;">
            <span style="color: rgba(200,196,231,0.6);">Notes</span>
            <span style="color: #fff; font-weight: 600;">{{ $po->notes }}</span>
          </div>
          @endif
        </div>

        {{-- Line Items --}}
        <div style="margin-bottom: 20px;">
          <div style="font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 12px;">
            Line Items
          </div>
          <table style="width: 100%; border-collapse: collapse; font-family: 'Space Grotesk', sans-serif; font-size: .75rem;">
            <thead>
              <tr style="background: rgba(68,61,153,0.4);">
                <th style="padding: 8px; text-align: left; color: #C8C4E7; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1);">Part</th>
                <th style="padding: 8px; text-align: center; color: #C8C4E7; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1);">Qty</th>
                <th style="padding: 8px; text-align: center; color: #C8C4E7; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1);">Unit Price</th>
                <th style="padding: 8px; text-align: right; color: #C8C4E7; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1);">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @forelse($po->items as $item)
              <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                <td style="padding: 8px; color: #fff;">{{ $item->product->name }}</td>
                <td style="padding: 8px; text-align: center; color: #fff;">{{ $item->quantity }}</td>
                <td style="padding: 8px; text-align: center; color: #fff;">₱{{ number_format($item->unit_price, 2) }}</td>
                <td style="padding: 8px; text-align: right; color: #9CD465; font-weight: 600;">₱{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="4" style="padding: 8px; text-align: center; color: rgba(200,196,231,0.5);">No items</td>
              </tr>
              @endforelse
            </tbody>
          </table>
          <div style="text-align: right; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.1); margin-top: 8px;">
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: .85rem; font-weight: 600; color: #C8C4E7; margin-bottom: 4px;">Total Amount</div>
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.2rem; font-weight: 700; color: #9CD465;">₱{{ number_format($po->total_amount, 2) }}</div>
          </div>
        </div>

        {{-- Workflow Status --}}
        <div>
          <div style="font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 12px;">
            Workflow Status
          </div>
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; margin-bottom: 8px; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
            <span style="color: rgba(200,196,231,0.6);">Current Status</span>
            <span style="color: #fff; font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $po->status)) }}</span>
          </div>
          @if($po->status === 'approved')
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; margin-bottom: 8px; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
            <span style="color: rgba(200,196,231,0.6);">Approved By</span>
            <span style="color: #fff; font-weight: 600;">{{ $po->approvedBy?->name ?? 'N/A' }}</span>
          </div>
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; padding: 8px 0;">
            <span style="color: rgba(200,196,231,0.6);">Approved At</span>
            <span style="color: #fff; font-weight: 600;">{{ $po->approved_at?->format('M d, Y H:i') ?? 'N/A' }}</span>
          </div>
          @elseif($po->status === 'rejected')
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; margin-bottom: 8px; padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
            <span style="color: rgba(200,196,231,0.6);">Rejected By</span>
            <span style="color: #fff; font-weight: 600;">{{ $po->approvedBy?->name ?? 'N/A' }}</span>
          </div>
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; padding: 8px 0;">
            <span style="color: rgba(200,196,231,0.6);">Rejection Reason</span>
            <span style="color: #F5A0A0; font-weight: 600;">{{ $po->rejection_reason }}</span>
          </div>
          @elseif($po->status === 'received')
          <div style="display: flex; justify-content: space-between; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; padding: 8px 0;">
            <span style="color: rgba(200,196,231,0.6);">Received At</span>
            <span style="color: #fff; font-weight: 600;">{{ $po->received_at?->format('M d, Y') ?? 'N/A' }}</span>
          </div>
          @endif
        </div>

      </div>
      <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,0.12); padding: 16px 20px; display: flex; gap: 12px; justify-content: flex-end;">
        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal"
                style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 600; cursor: pointer;">
          Close
        </button>
      </div>
    </div>
  </div>
</div>
@endforeach
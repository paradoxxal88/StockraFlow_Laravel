{{-- resources/views/modals/po-approve.blade.php --}}
{{-- PO Approve modal — triggered from PO list (admin only) --}}
{{-- Usage: @include('modals.po-approve') in purchase-orders/index.blade.php --}}

@foreach($pos as $po)
  @if($po->status === 'submitted' && auth()->user()->role === 'admin')
  <div class="modal fade" id="approvePOModal{{ $po->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="background: #27255D; border: 1.5px solid #6B5FBF; border-radius: 14px;">
        <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
          <h5 class="modal-title" style="font-family: 'Audiowide', sans-serif; font-size: .95rem; margin: 0;">
            Approve {{ $po->po_number }}
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('purchase-orders.approve', $po->id) }}">
          @csrf
          @method('PATCH')
          <div class="modal-body" style="padding: 20px;">
            <p style="font-family: 'Space Grotesk', sans-serif; font-size: .85rem; color: rgba(200,196,231,0.8); margin: 0;">
              Approve this purchase order from <strong>{{ $po->supplier->company_name }}</strong> for <strong style="color: #9CD465;">₱{{ number_format($po->total_amount, 2) }}</strong>?
            </p>
          </div>
          <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,0.12); padding: 16px 20px; display: flex; gap: 12px; justify-content: flex-end;">
            <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal"
                    style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 600; cursor: pointer;">
              Cancel
            </button>
            <button type="submit" class="btn-modal-approve"
                    style="background: rgba(52,109,17,0.7); border: 1px solid #3B6D11; border-radius: 6px; color: #9CD465; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 700; cursor: pointer;">
              Approve PO
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endif
@endforeach
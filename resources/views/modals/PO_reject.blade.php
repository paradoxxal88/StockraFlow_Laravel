{{-- resources/views/modals/po-reject.blade.php --}}
{{-- PO Reject modal — triggered from PO list (admin only) --}}
{{-- Usage: @include('modals.po-reject') in purchase-orders/index.blade.php --}}

@foreach($pos as $po)
  @if($po->status === 'submitted' && auth()->user()->role === 'admin')
  <div class="modal fade" id="rejectPOModal{{ $po->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="background: #27255D; border: 1.5px solid #6B5FBF; border-radius: 14px;">
        <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
          <h5 class="modal-title" style="font-family: 'Audiowide', sans-serif; font-size: .95rem; margin: 0;">
            Reject {{ $po->po_number }}
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('purchase-orders.reject', $po->id) }}">
          @csrf
          @method('PATCH')
          <div class="modal-body" style="padding: 20px;">
            <label style="display: block; font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 8px;">
              Rejection Reason <span style="color: #F5A0A0;">*</span>
            </label>
            <textarea name="rejection_reason" class="reject-textarea"
                      rows="5" required
                      placeholder="Enter reason for rejection..."
                      style="width: 100%; background: rgba(255,255,255,0.06); border: 1.5px solid #6B5FBF; border-radius: 6px; padding: 10px 12px; color: #fff; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; resize: vertical; box-sizing: border-box;"></textarea>
          </div>
          <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,0.12); padding: 16px 20px; display: flex; gap: 12px; justify-content: flex-end;">
            <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal"
                    style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 600; cursor: pointer;">
              Cancel
            </button>
            <button type="submit" class="btn-modal-reject"
                    style="background: rgba(134,22,22,0.7); border: 1px solid #861616; border-radius: 6px; color: #F5A0A0; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 700; cursor: pointer;">
              Reject PO
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endif
@endforeach
{{-- resources/views/modals/delivery-receive.blade.php --}}
{{-- Delivery receive modal — triggered from deliveries list --}}
{{-- Usage: @include('modals.delivery-receive') in deliveries/index.blade.php --}}

@foreach($purchase_orders as $po)
<div class="modal fade" id="receiveDeliveryModal{{ $po->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="background: #27255D; border: 1.5px solid #6B5FBF; border-radius: 14px;">
      <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
        <h5 class="modal-title" style="font-family: 'Audiowide', sans-serif; font-size: .95rem; margin: 0;">
          Receive Delivery — {{ $po->po_number }}
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" action="{{ route('deliveries.store') }}" id="receiveForm{{ $po->id }}">
        @csrf
        <input type="hidden" name="purchase_order_id" value="{{ $po->id }}" />

        <div class="modal-body" style="padding: 20px;">

          {{-- Info banner --}}
          <div style="background: rgba(24,95,165,0.15); border: 1px solid rgba(24,95,165,0.3); border-radius: 6px; padding: 12px 14px; margin-bottom: 20px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; color: #85B7EB;">
            ℹ Stock will update only when you confirm receipt. You can record partial deliveries.
          </div>

          {{-- PO Header --}}
          <div style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.1);">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem;">
              <div>
                <div style="color: rgba(200,196,231,0.6); margin-bottom: 4px;">Supplier</div>
                <div style="color: #fff; font-weight: 600;">{{ $po->supplier->company_name }}</div>
              </div>
              <div>
                <div style="color: rgba(200,196,231,0.6); margin-bottom: 4px;">Total Amount</div>
                <div style="color: #9CD465; font-weight: 700;">₱{{ number_format($po->total_amount, 2) }}</div>
              </div>
            </div>
          </div>

          {{-- Line items table --}}
          <div style="margin-bottom: 20px;">
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 12px;">
              Line Items
            </div>
            <table style="width: 100%; border-collapse: collapse; font-family: 'Space Grotesk', sans-serif; font-size: .78rem;">
              <thead>
                <tr style="background: rgba(68,61,153,0.4);">
                  <th style="padding: 10px; text-align: left; color: #C8C4E7; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1);">Part</th>
                  <th style="padding: 10px; text-align: center; color: #C8C4E7; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1);">Ordered</th>
                  <th style="padding: 10px; text-align: center; color: #C8C4E7; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1);">Received</th>
                </tr>
              </thead>
              <tbody>
                @foreach($po->items as $item)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                  <td style="padding: 10px; color: #fff;">{{ $item->product->name }}</td>
                  <td style="padding: 10px; text-align: center; color: rgba(200,196,231,0.7);">{{ $item->quantity }}</td>
                  <td style="padding: 10px; text-align: center;">
                    <input type="number" name="items[{{ $item->id }}][received_qty]"
                           min="0" max="{{ $item->quantity }}" value="{{ $item->quantity }}"
                           style="width: 60px; background: rgba(255,255,255,0.08); border: 1px solid rgba(200,196,231,0.3); border-radius: 4px; padding: 6px 8px; color: #fff; font-family: 'Space Grotesk', sans-serif; font-size: 10px; text-align: center; box-sizing: border-box;" />
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          {{-- Notes field --}}
          <div>
            <label style="display: block; font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 8px;">
              Delivery Notes
            </label>
            <textarea name="notes"
                      style="width: 100%; background: rgba(255,255,255,0.08); border: 1.5px solid rgba(200,196,231,0.3); border-radius: 6px; padding: 10px 12px; color: #fff; font-family: 'Space Grotesk', sans-serif; font-size: 11px; resize: vertical; min-height: 60px; box-sizing: border-box;"
                      placeholder="Any notes about this delivery..."></textarea>
          </div>

        </div>

        <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,0.12); padding: 16px 20px; display: flex; gap: 12px; justify-content: flex-end;">
          <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal"
                  style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 600; cursor: pointer;">
            Cancel
          </button>
          <button type="submit" class="btn-modal-submit"
                  style="background: #443D99; border: none; border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 700; cursor: pointer; text-transform: uppercase; letter-spacing: 0.05em;">
            Confirm Receipt
          </button>
        </div>

      </form>
    </div>
  </div>
</div>
@endforeach
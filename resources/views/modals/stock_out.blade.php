{{-- resources/views/modals/stock-out.blade.php --}}
{{-- Stock Out modal — triggered from inventory pages --}}
{{-- Usage: @include('modals.stock-out') in inventory/index.blade.php --}}

@foreach($products as $product)
  @if($product->stock > 0)
  <div class="modal fade" id="stockOutModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="background: #27255D; border: 1.5px solid #6B5FBF; border-radius: 14px;">
        <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
          <h5 class="modal-title" style="font-family: 'Audiowide', sans-serif; font-size: .95rem; margin: 0;">
            Stock Out — {{ $product->name }}
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <form method="POST" action="{{ route('stock-movements.store') }}">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}" />
          <input type="hidden" name="movement_type" value="out" />

          <div class="modal-body" style="padding: 20px;">

            {{-- Current stock display --}}
            <div style="display: flex; justify-content: space-between; margin-bottom: 16px; padding: 12px; background: rgba(156,212,101,0.1); border: 1px solid rgba(156,212,101,0.3); border-radius: 6px;">
              <span style="font-family: 'Space Grotesk', sans-serif; font-size: .78rem; color: rgba(200,196,231,0.7);">Current Stock</span>
              <span style="font-family: 'Space Grotesk', sans-serif; font-size: .9rem; font-weight: 700; color: #9CD465;">{{ $product->stock }} units</span>
            </div>

            {{-- Quantity to remove --}}
            <div style="margin-bottom: 16px;">
              <label style="display: block; font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 8px;">
                Quantity to Remove <span style="color: #F5A0A0;">*</span>
              </label>
              <input type="number" name="quantity" class="modal-input-qty"
                     min="1" max="{{ $product->stock }}" required
                     placeholder="0"
                     style="width: 100%; background: rgba(255,255,255,0.08); border: 1.5px solid rgba(200,196,231,0.3); border-radius: 6px; padding: 10px 12px; color: #fff; font-family: 'Space Grotesk', sans-serif; font-size: 11px; box-sizing: border-box;" />
              <div style="font-family: 'Space Grotesk', sans-serif; font-size: 11px; color: rgba(200,196,231,0.65); margin-top: 4px;">
                Max: {{ $product->stock }} units available
              </div>
            </div>

            {{-- Reason dropdown --}}
            <div>
              <label style="display: block; font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 8px;">
                Reason <span style="color: #F5A0A0;">*</span>
              </label>
              <select name="reason" required
                      style="width: 100%; background: rgba(255,255,255,0.08); border: 1.5px solid rgba(200,196,231,0.3); border-radius: 6px; padding: 10px 12px; color: #fff; font-family: 'Space Grotesk', sans-serif; font-size: 11px; box-sizing: border-box;">
                <option value="">— Select reason —</option>
                <option value="customer_purchase">Customer Purchase</option>
                <option value="damaged_lost">Damaged / Lost</option>
              </select>
            </div>

          </div>

          <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,0.12); padding: 16px 20px; display: flex; gap: 12px; justify-content: flex-end;">
            <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal"
                    style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 600; cursor: pointer;">
              Cancel
            </button>
            <button type="submit" class="btn-modal-submit"
                    style="background: #443D99; border: none; border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 700; cursor: pointer; text-transform: uppercase; letter-spacing: 0.05em;">
              Record Stock Out
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>
  @endif
@endforeach
{{-- resources/views/modals/product-delete.blade.php --}}
{{-- Product delete modal — triggered from inventory (admin only) --}}
{{-- Usage: @include('modals.product-delete') in inventory/index.blade.php --}}

@if(auth()->user()->role === 'admin')
  @foreach($products as $product)
  <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="background: #27255D; border: 1.5px solid #6B5FBF; border-radius: 14px;">
        <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
          <h5 class="modal-title" style="font-family: 'Audiowide', sans-serif; font-size: .95rem; margin: 0;">
            Delete {{ $product->name }}
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('products.destroy', $product->id) }}">
          @csrf
          @method('DELETE')
          <div class="modal-body" style="padding: 20px;">
            <p style="font-family: 'Space Grotesk', sans-serif; font-size: .85rem; color: rgba(200,196,231,0.8); margin: 0;">
              Are you sure? Deleting <strong>{{ $product->name }}</strong> is permanent.
            </p>
          </div>
          <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,0.12); padding: 16px 20px; display: flex; gap: 12px; justify-content: flex-end;">
            <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal"
                    style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 600; cursor: pointer;">
              Cancel
            </button>
            <button type="submit" class="btn-modal-delete"
                    style="background: rgba(134,22,22,0.7); border: 1px solid #861616; border-radius: 6px; color: #F5A0A0; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 700; cursor: pointer;">
              Delete Product
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endforeach
@endif
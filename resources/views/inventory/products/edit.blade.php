@extends('layouts.app')
@section('title', 'Edit Product')

@section('content')
<div class="inv-prod-create inv-prod-edit">

{{-- Title row --}}
<div style="display:flex;align-items:center;gap:14px;">
    <h1 class="page-title">Edit Product</h1>
    <span style="font-family:'Space Grotesk',sans-serif;font-size:.78rem;color:rgba(200,196,231,0.5);">
        {{ $product->sku }}
    </span>
</div>

{{-- Form card --}}
<div class="form-card">
    <form method="POST" action="{{ route('products.update', $product->id) }}">
        @csrf
        @method('PUT')

        <div class="form-cols">

            {{-- ── Left column: product fields ── --}}
            <div>
                <div class="form-group">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-input"
                           value="{{ $product->sku }}" readonly>
                    <div style="font-family:'Space Grotesk',sans-serif;font-size:.68rem;color:rgba(200,196,231,0.4);margin-top:4px;">
                        SKU cannot be changed after creation.
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Product Name <span style="color:#F5A0A0;">*</span></label>
                    <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'form-input-error' : '' }}"
                           value="{{ old('name', $product->name) }}" required>
                    @error('name')<div class="form-error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-textarea">{{ old('description', $product->description) }}</textarea>
                    @error('description')<div class="form-error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Category <span style="color:#F5A0A0;">*</span></label>
                    <select name="category_id" class="form-select {{ $errors->has('category_id') ? 'form-input-error' : '' }}" required>
                        <option value="">— Select Category —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="form-error-msg">{{ $message }}</div>@enderror
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-input"
                               value="{{ old('brand', $product->brand) }}" placeholder="e.g. AMD">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Model Number</label>
                        <input type="text" name="model_number" class="form-input"
                               value="{{ old('model_number', $product->model_number) }}">
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Unit</label>
                        <input type="text" name="unit" class="form-input"
                               value="{{ old('unit', $product->unit) }}" placeholder="piece">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Unit Price <span style="color:#F5A0A0;">*</span></label>
                        <input type="number" name="unit_price" class="form-input {{ $errors->has('unit_price') ? 'form-input-error' : '' }}"
                               value="{{ old('unit_price', $product->unit_price) }}"
                               step="0.01" min="0" required>
                        @error('unit_price')<div class="form-error-msg">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Stock: read-only display --}}
                <div class="form-group">
                    <label class="form-label">Current Stock</label>
                    <div class="stock-display">
                        <div class="stock-num">{{ $product->stock }}</div>
                        <div class="stock-note">
                            Stock is updated via Deliveries and Stock Out only.
                        </div>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Min Stock <span style="color:#F5A0A0;">*</span></label>
                        <input type="number" name="min_stock" class="form-input {{ $errors->has('min_stock') ? 'form-input-error' : '' }}"
                               value="{{ old('min_stock', $product->min_stock) }}" min="0" required>
                        @error('min_stock')<div class="form-error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Reorder Qty</label>
                        <input type="number" name="reorder_qty" class="form-input"
                               value="{{ old('reorder_qty', $product->reorder_qty) }}" min="0">
                    </div>
                </div>
            </div>

            {{-- ── Right column: supplier chips ── --}}
            <div>
                <div class="form-label" style="margin-bottom:12px;">Linked Suppliers</div>
                @php $linkedIds = $product->suppliers->pluck('id')->toArray(); @endphp
                <div class="supplier-list">
                    @forelse($suppliers as $supplier)
                    @php $checked = in_array($supplier->id, old('supplier_ids', $linkedIds)); @endphp
                    <label class="supplier-chip {{ $checked ? 'checked' : '' }}" id="chip-{{ $supplier->id }}">
                        <input type="checkbox" name="supplier_ids[]"
                               value="{{ $supplier->id }}"
                               {{ $checked ? 'checked' : '' }}
                               onchange="toggleChip(this)">
                        <div>
                            <div class="chip-name">{{ $supplier->company_name }}</div>
                            @if($supplier->contact_name)
                                <div class="chip-contact">{{ $supplier->contact_name }}</div>
                            @endif
                        </div>
                    </label>
                    @empty
                    <div style="font-family:'Space Grotesk',sans-serif;font-size:.78rem;color:rgba(200,196,231,0.4);text-align:center;padding:24px 0;">
                        No active suppliers available.
                    </div>
                    @endforelse
                </div>
            </div>

        </div>{{-- /form-cols --}}

        <div class="form-footer">
            <x-primary-button>Save Changes</x-primary-button>
            <a href="{{ route('inventory.index') }}" class="btn-cancel-link">Cancel</a>
        </div>

    </form>
</div>

{{-- ── Danger zone ── --}}
<div class="danger-zone">
    <div class="danger-zone-title">Delete Product</div>
    <div class="danger-zone-text">
        This action is permanent. The product and all its supplier links will be removed.
        Products with stock movement history cannot be deleted.
    </div>
    <button type="button" class="btn-danger"
            data-delete-url="{{ route('products.destroy', $product->id) }}"
            data-item-name="{{ $product->name }}">
        Delete Product
    </button>
</div>

</div>

@endsection

@push('scripts')
<script>
feather.replace();
function toggleChip(checkbox) {
    checkbox.closest('.supplier-chip').classList.toggle('checked', checkbox.checked);
}
</script>
@endpush

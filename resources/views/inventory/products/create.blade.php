@extends('layouts.app')
@section('title', 'Add New Product')

@section('content')
<div class="inv-prod-create">
{{-- Title row --}}
<div style="display:flex;align-items:center;gap:14px;">
    <h1 class="page-title">Add New Product</h1>
</div>

{{-- Form card --}}
<div class="form-card">
    <form method="POST" action="{{ route('products.store') }}">
        @csrf

        <div class="form-cols">

            {{-- ── Left column: product fields ── --}}
            <div>
                <div class="form-group">
                    <label class="form-label">SKU <span style="color:#F5A0A0;">*</span></label>
                    <input type="text" name="sku" class="form-input {{ $errors->has('sku') ? 'form-input-error' : '' }}"
                           value="{{ old('sku') }}" placeholder="e.g. SKU-001" required>
                    @error('sku')<div class="form-error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Product Name <span style="color:#F5A0A0;">*</span></label>
                    <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'form-input-error' : '' }}"
                           value="{{ old('name') }}" placeholder="e.g. AMD Ryzen 5 7600X" required>
                    @error('name')<div class="form-error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-textarea" placeholder="Optional product description...">{{ old('description') }}</textarea>
                    @error('description')<div class="form-error-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Category <span style="color:#F5A0A0;">*</span></label>
                    <select name="category_id" class="form-select {{ $errors->has('category_id') ? 'form-input-error' : '' }}" required>
                        <option value="">— Select Category —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="form-error-msg">{{ $message }}</div>@enderror
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-input" value="{{ old('brand') }}" placeholder="e.g. AMD">
                        @error('brand')<div class="form-error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Model Number</label>
                        <input type="text" name="model_number" class="form-input" value="{{ old('model_number') }}" placeholder="e.g. 100-100000593WOF">
                        @error('model_number')<div class="form-error-msg">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Unit</label>
                        <input type="text" name="unit" class="form-input" value="{{ old('unit', 'piece') }}" placeholder="piece">
                        @error('unit')<div class="form-error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Unit Price <span style="color:#F5A0A0;">*</span></label>
                        <input type="number" name="unit_price" class="form-input {{ $errors->has('unit_price') ? 'form-input-error' : '' }}"
                               value="{{ old('unit_price') }}" step="0.01" min="0" placeholder="0.00" required>
                        @error('unit_price')<div class="form-error-msg">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Initial Stock <span style="color:#F5A0A0;">*</span></label>
                        <input type="number" name="stock" class="form-input {{ $errors->has('stock') ? 'form-input-error' : '' }}"
                               value="{{ old('stock', 0) }}" min="0" required>
                        @error('stock')<div class="form-error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Min Stock <span style="color:#F5A0A0;">*</span></label>
                        <input type="number" name="min_stock" class="form-input {{ $errors->has('min_stock') ? 'form-input-error' : '' }}"
                               value="{{ old('min_stock', 0) }}" min="0" required>
                        @error('min_stock')<div class="form-error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Reorder Qty</label>
                        <input type="number" name="reorder_qty" class="form-input"
                               value="{{ old('reorder_qty') }}" min="0" placeholder="0">
                        @error('reorder_qty')<div class="form-error-msg">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- ── Right column: supplier chips ── --}}
            <div>
                <div class="form-label" style="margin-bottom:12px;">Linked Suppliers</div>
                <div class="supplier-list">
                    @forelse($suppliers as $supplier)
                    @php $checked = in_array($supplier->id, old('supplier_ids', [])); @endphp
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
                    <div class="no-suppliers">No active suppliers available.</div>
                    @endforelse
                </div>
            </div>

        </div>{{-- /form-cols --}}

        <div class="form-footer">
            <x-primary-button>Add Product</x-primary-button>
            <a href="{{ route('inventory.index') }}" class="btn-cancel-link">Cancel</a>
        </div>

    </form>
</div>
</div>

@endsection

@push('scripts')
<script>
feather.replace();
function toggleChip(checkbox) {
    const chip = checkbox.closest('.supplier-chip');
    chip.classList.toggle('checked', checkbox.checked);
}
</script>
@endpush

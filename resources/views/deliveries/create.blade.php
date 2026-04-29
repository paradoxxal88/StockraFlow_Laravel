@extends('layouts.app')
@section('title', 'Record Delivery')

@section('content')
<div class="delivery-create-page">

<div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
    <a href="{{ route('deliveries.index') }}"
       style="font-family:'Space Grotesk',sans-serif;font-size:.78rem;color:rgba(200,196,231,0.6);text-decoration:none;">
        ← Deliveries
    </a>
</div>
<h1 class="page-title" style="margin-bottom:24px;">Record Delivery</h1>

@if($errors->any())
<div style="background:rgba(163,45,45,0.25);border:1.5px solid rgba(245,160,160,0.4);border-radius:10px;padding:12px 18px;margin-bottom:18px;">
    <ul style="margin:0;padding:0 0 0 16px;font-family:'Space Grotesk',sans-serif;font-size:.82rem;color:#F5A0A0;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="delivery-form-card">
    <form method="POST" action="{{ route('deliveries.store') }}" id="deliveryForm" onsubmit="if(!this.checkValidity()) return false; const btn = this.querySelector('.btn-save'); btn.disabled = true; btn.textContent = 'Processing...';">
        @csrf

        {{-- PO selector --}}
        <p class="form-section-title">Purchase Order</p>

        <div class="form-group">
            <label class="form-label">Select Approved PO</label>
            <select name="purchase_order_id" id="poSelect"
                    class="form-select {{ $errors->has('purchase_order_id') ? 'form-input-error' : '' }}"
                    required>
                <option value="">— Select a Purchase Order —</option>
                @foreach($approved_pos as $po)
                    <option value="{{ $po->id }}"
                            data-items="{{ json_encode($po->items->map(fn($i) => [
                                'product_id'   => $i->product_id,
                                'product_name' => $i->product->name ?? '—',
                                'sku'          => $i->product->sku ?? '—',
                                'quantity'     => $i->quantity,
                            ])) }}"
                            {{ old('purchase_order_id') == $po->id ? 'selected' : '' }}>
                        {{ $po->po_number }} — {{ $po->supplier->company_name ?? '—' }}
                    </option>
                @endforeach
            </select>
            @error('purchase_order_id')
                <div class="form-error-msg">{{ $message }}</div>
            @enderror
        </div>

        <hr class="form-divider">

        {{-- Items table --}}
        <p class="form-section-title">Items Received</p>

        <div id="itemsWrap">
            <div class="items-placeholder" id="itemsPlaceholder">
                Select a purchase order above to load its items.
            </div>
            <table class="items-table" id="itemsTable" style="display:none;">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Part Name</th>
                        <th>Ordered Qty</th>
                        <th>Received Qty</th>
                    </tr>
                </thead>
                <tbody id="itemsTbody"></tbody>
            </table>
        </div>

        @error('items')
            <div class="form-error-msg" style="margin-top:8px;">{{ $message }}</div>
        @enderror

        <hr class="form-divider">

        {{-- Notes --}}
        <div class="form-group">
            <label class="form-label">Notes <span style="color:rgba(200,196,231,0.4);font-weight:400;">(optional)</span></label>
            <textarea name="notes" class="form-textarea">{{ old('notes') }}</textarea>
        </div>

        <div style="display:flex;gap:12px;margin-top:8px;">
            <button type="submit" class="btn-save">Record Delivery</button>
            <a href="{{ route('deliveries.index') }}" class="btn-cancel">Cancel</a>
        </div>
    </form>
</div>

</div>
@endsection

@push('scripts')
<script>
const poSelect   = document.getElementById('poSelect');
const placeholder = document.getElementById('itemsPlaceholder');
const table      = document.getElementById('itemsTable');
const tbody      = document.getElementById('itemsTbody');

function renderItems(items) {
    tbody.innerHTML = '';
    if (!items || items.length === 0) {
        placeholder.style.display = 'block';
        table.style.display = 'none';
        return;
    }
    placeholder.style.display = 'none';
    table.style.display = 'table';

    items.forEach((item, i) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td style="color:rgba(200,196,231,0.6);font-size:.75rem;">${item.sku}</td>
            <td>${item.product_name}</td>
            <td>
                <input type="hidden" name="items[${i}][product_id]"   value="${item.product_id}">
                <span style="font-family:'Space Grotesk',sans-serif;">${item.quantity}</span>
            </td>
            <td>
                <input type="number" name="items[${i}][received_qty]"
                       class="qty-input" min="0" max="${item.quantity}" step="1"
                       value="${item.quantity}" oninput="this.setCustomValidity(''); if(!this.checkValidity()) this.reportValidity();" required>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

poSelect.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    if (!this.value) {
        placeholder.style.display = 'block';
        table.style.display = 'none';
        tbody.innerHTML = '';
        return;
    }
    try {
        const items = JSON.parse(selected.dataset.items || '[]');
        renderItems(items);
    } catch (e) {
        placeholder.style.display = 'block';
        table.style.display = 'none';
    }
});

// Re-render on page reload with old value
if (poSelect.value) {
    const selected = poSelect.options[poSelect.selectedIndex];
    try {
        renderItems(JSON.parse(selected.dataset.items || '[]'));
    } catch (e) {}
}
</script>
@endpush

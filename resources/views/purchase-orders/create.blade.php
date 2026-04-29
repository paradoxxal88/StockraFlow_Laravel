@extends('layouts.app')

@section('title', 'Create Purchase Order')



@section('content')

{{-- Page header --}}
<div class="create-po-header">
  <h1>Create Purchase Order</h1>
  <div class="po-number-placeholder">Auto-assigned</div>
</div>

{{-- Main form --}}
<form id="poForm" method="POST" action="{{ route('purchase-orders.store') }}" onsubmit="if(!this.checkValidity()) return false; Array.from(this.querySelectorAll('button[type=submit]')).forEach(b => { b.disabled = true; b.dataset.originalText = b.innerHTML; b.innerHTML = 'Processing...'; });">
  @csrf

  <div class="po-form-container">

    {{-- ── LEFT COLUMN: Form fields ── --}}
    <div>

      {{-- PO DETAILS Card --}}
      <x-card title="PO DETAILS">
        {{-- Supplier (required) --}}
        <div class="form-group {{ $errors->has('supplier_id') ? 'form-error' : '' }}">
          <x-input-label for="supplier_id">Supplier <span class="required">*</span></x-input-label>
          <select name="supplier_id" id="supplier_id" class="form-select" required>
            <option value="">— Select a supplier —</option>
            @foreach($suppliers as $supplier)
              <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                {{ $supplier->company_name }}
              </option>
            @endforeach
          </select>
          @if($errors->has('supplier_id'))
            <div class="error-text">{{ $errors->first('supplier_id') }}</div>
          @endif
        </div>

        {{-- Notes (optional) --}}
        <div class="form-group {{ $errors->has('notes') ? 'form-error' : '' }}">
          <x-input-label for="notes">Notes</x-input-label>
          <textarea name="notes" id="notes" class="form-textarea" placeholder="Urgent restock needed...">{{ old('notes') }}</textarea>
          @if($errors->has('notes'))
            <div class="error-text">{{ $errors->first('notes') }}</div>
          @endif
        </div>
      </x-card>

      {{-- LINE ITEMS Card --}}
      <x-card title="LINE ITEMS" style="margin-top: 24px;">

        <table class="line-items-table" id="lineItemsTable">
          <thead>
            <tr>
              <th style="width: 45%;">Part</th>
              <th style="width: 18%;">Qty</th>
              <th style="width: 22%;">Unit Price</th>
              <th style="width: 15%;">Subtotal</th>
            </tr>
          </thead>
          <tbody id="lineItemsBody">
            {{-- Rows populated by JS (on page load, show empty template) --}}
          </tbody>
        </table>

        {{-- Add item button --}}
        <button type="button" class="btn-add-item" onclick="addLineItem()">
          + Add Item
        </button>

        {{-- Line items total --}}
        <div class="line-items-footer">
          <div class="line-items-total-label">Total</div>
          <div class="line-items-total-value" id="lineItemsTotal">₱0.00</div>
        </div>

        @if($errors->has('items'))
          <div class="error-text" style="margin-top: 12px;">{{ $errors->first('items') }}</div>
        @endif
      </x-card>

      {{-- Form actions --}}
      <div class="form-actions">
        <a href="{{ route('purchase-orders.index') }}" class="btn-cancel">Cancel</a>
        <button type="submit" name="action" value="draft" class="btn-draft">
          Save Draft
        </button>
        <x-primary-button name="action" value="submit">
          Submit for Approval
        </x-primary-button>
      </div>

    </div>{{-- /left column --}}

    {{-- ── RIGHT COLUMN: Order summary ── --}}
    <div>
      <div class="order-summary-card">

        {{-- Order summary section --}}
        <div class="summary-section">
          <div class="summary-section-title">Order Summary</div>
          <div id="summaryItems">
            {{-- Populated by JS --}}
          </div>
          <div class="summary-total">
            <span class="summary-total-label">Total</span>
            <span class="summary-total-value" id="summaryTotal">₱0.00</span>
          </div>
        </div>

        {{-- PO Workflow section --}}
        <div class="summary-section">
          <div class="summary-section-title">PO Workflow</div>
          <div style="font-family: 'Space Grotesk', sans-serif; font-size: 12px;">
            <div class="workflow-step active">
              ● Edit / Save Draft
            </div>
            <div class="workflow-step">
              ● Submitted
            </div>
            <div class="workflow-step">
              ● Approved / Rejected
            </div>
            <div class="workflow-step">
              ● Received
            </div>
          </div>
        </div>

      </div>{{-- /order-summary-card --}}
    </div>{{-- /right column --}}

  </div>{{-- /po-form-container --}}

</form>

{{-- Hidden template for line items (cloned on "Add Item") --}}
<template id="lineItemTemplate">
  <tr class="line-item-row">
    <td>
      <select class="line-items-select product-select" name="items[INDEX][product_id]" required>
        <option value="">— Select part —</option>
        @foreach($products as $product)
          <option value="{{ $product->id }}" data-price="{{ $product->unit_price }}">
            {{ $product->name }}
          </option>
        @endforeach
      </select>
    </td>
    <td>
      <input type="number" class="line-items-input quantity-input"
             name="items[INDEX][quantity]" placeholder="0" min="1" step="1" oninput="this.setCustomValidity(''); if(!this.checkValidity()) this.reportValidity();" required />
    </td>
    <td>
      <input type="number" class="line-items-input price-input"
             name="items[INDEX][unit_price]" placeholder="0.00" step="0.01" min="0" oninput="this.setCustomValidity(''); if(!this.checkValidity()) this.reportValidity();" required />
    </td>
    <td class="line-items-subtotal">₱0.00</td>
    <td style="text-align: center;">
      <button type="button" class="line-items-remove" onclick="removeLineItem(this)">×</button>
    </td>
  </tr>
</template>

@endsection

@push('scripts')
<script>
  let itemCount = 0;

  document.addEventListener('DOMContentLoaded', function() {
    const oldItems = @json(old('items', []));
    if (oldItems.length > 0) {
      oldItems.forEach((item, index) => {
        addLineItem(item.product_id, item.quantity, item.unit_price);
      });
    } else {
      addLineItem();
    }
  });

  function addLineItem(productId = null, quantity = null, unitPrice = null) {
    const template = document.getElementById('lineItemTemplate');
    const tbody = document.getElementById('lineItemsBody');
    const clone = template.content.cloneNode(true);

    // Replace INDEX with actual item count
    clone.querySelectorAll('[name*="[INDEX]"]').forEach(el => {
      el.name = el.name.replace('[INDEX]', `[${itemCount}]`);
    });

    // Set old values if provided
    if (productId) {
      clone.querySelector('.product-select').value = productId;
    }
    if (quantity) {
      clone.querySelector('.quantity-input').value = quantity;
    }
    if (unitPrice) {
      clone.querySelector('.price-input').value = unitPrice;
    }

    // Add change listeners
    const row = tbody.appendChild(clone).querySelector('.line-item-row');
    attachLineItemListeners(row);

    itemCount++;
  }

  function attachLineItemListeners(row) {
    const qtyInput = row.querySelector('.quantity-input');
    const priceInput = row.querySelector('.price-input');
    const productSelect = row.querySelector('.product-select');

    // On product change, pre-fill unit price from product.price
    productSelect.addEventListener('change', function() {
      const selectedOption = this.options[this.selectedIndex];
      const price = selectedOption.getAttribute('data-price');
      if (price) {
        priceInput.value = price;
      }
    });

    // On qty/price change, recalculate totals
    qtyInput.addEventListener('input', updateTotals);
    priceInput.addEventListener('input', updateTotals);
  }

  function removeLineItem(btn) {
    const row = btn.closest('tr');
    row.remove();
    updateTotals();
  }

  function updateTotals() {
    const tbody = document.getElementById('lineItemsBody');
    const rows = tbody.querySelectorAll('.line-item-row');
    let grandTotal = 0;

    rows.forEach(row => {
      const qty = parseFloat(row.querySelector('.quantity-input').value) || 0;
      const price = parseFloat(row.querySelector('.price-input').value) || 0;
      const subtotal = qty * price;
      row.querySelector('.line-items-subtotal').textContent = '₱' + subtotal.toFixed(2);
      grandTotal += subtotal;
    });

    // Update totals
    document.getElementById('lineItemsTotal').textContent = '₱' + grandTotal.toFixed(2);
    document.getElementById('summaryTotal').textContent = '₱' + grandTotal.toFixed(2);

    // Update summary items list
    updateSummaryItems();
  }

  function updateSummaryItems() {
    const tbody = document.getElementById('lineItemsBody');
    const rows = tbody.querySelectorAll('.line-item-row');
    const summaryItems = document.getElementById('summaryItems');
    summaryItems.innerHTML = '';

    rows.forEach(row => {
      const productSelect = row.querySelector('.product-select');
      const qty = row.querySelector('.quantity-input').value || '0';
      const subtotal = row.querySelector('.line-items-subtotal').textContent;

      if (productSelect.value) {
        const productName = productSelect.options[productSelect.selectedIndex].text;
        const item = document.createElement('div');
        item.className = 'summary-item';
        item.innerHTML = `
          <span class="summary-item-label">${productName} ×${qty}</span>
          <span class="summary-item-value highlight">${subtotal}</span>
        `;
        summaryItems.appendChild(item);
      }
    });
  }

  // Validation before submit
  document.getElementById('poForm').addEventListener('submit', function(e) {
    const tbody = document.getElementById('lineItemsBody');
    const rows = tbody.querySelectorAll('.line-item-row');

    if (rows.length === 0) {
      e.preventDefault();
      alert('Add at least one item to the purchase order.');
      return false;
    }

    // Check all rows are complete
    let isValid = true;
    rows.forEach(row => {
      const productSelect = row.querySelector('.product-select');
      const qty = row.querySelector('.quantity-input').value;
      const price = row.querySelector('.price-input').value;

      if (!productSelect.value || !qty || !price) {
        isValid = false;
      }
    });

    if (!isValid) {
      e.preventDefault();
      alert('All line items must have a product, quantity, and unit price.');
      Array.from(this.querySelectorAll('button[type=submit]')).forEach(b => { b.disabled = false; b.innerHTML = b.dataset.originalText || b.innerHTML; });
      return false;
    }
  });
</script>
@endpush
@foreach($suppliers as $supplier)
<div class="modal fade" id="editSupplierModal{{ $supplier->id }}"
     tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background:#27255D;border:1.5px solid #6B5FBF;border-radius:14px;color:#fff;">

            <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.12);padding:20px;">
                <h5 class="modal-title" style="font-family:'Audiowide',sans-serif;font-size:.95rem;margin:0;">
                    Edit Supplier
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('suppliers.update', $supplier->id) }}">
                @csrf
                @method('PATCH')

                <div class="modal-body" style="padding:20px;">

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                        <div>
                            <label class="modal-label">Company Name</label>
                            <input type="text" name="company_name"
                                   value="{{ $supplier->company_name }}"
                                   class="modal-textarea"
                                   style="height:42px;padding:0 14px;resize:none;"
                                   required>
                        </div>
                        <div>
                            <label class="modal-label">Contact Name</label>
                            <input type="text" name="contact_name"
                                   value="{{ $supplier->contact_name }}"
                                   class="modal-textarea"
                                   style="height:42px;padding:0 14px;resize:none;">
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                        <div>
                            <label class="modal-label">Email</label>
                            <input type="email" name="email"
                                   value="{{ $supplier->email }}"
                                   class="modal-textarea"
                                   style="height:42px;padding:0 14px;resize:none;">
                        </div>
                        <div>
                            <label class="modal-label">Phone</label>
                            <input type="text" name="phone"
                                   value="{{ $supplier->phone }}"
                                   class="modal-textarea"
                                   style="height:42px;padding:0 14px;resize:none;">
                        </div>
                    </div>

                    <div style="margin-bottom:16px;">
                        <label class="modal-label">Address</label>
                        <textarea name="address" class="modal-textarea" rows="2">{{ $supplier->address }}</textarea>
                    </div>

                    <div style="max-width:220px;">
                        <label class="modal-label">Status</label>
                        <select name="status" class="modal-textarea" style="height:42px;padding:0 14px;">
                            <option value="active"   {{ $supplier->status === 'active'   ? 'selected' : '' }}
                                    style="background:#27255D;">Active</option>
                            <option value="inactive" {{ $supplier->status === 'inactive' ? 'selected' : '' }}
                                    style="background:#27255D;">Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.12);padding:16px 20px;display:flex;gap:12px;justify-content:flex-end;">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-modal-approve">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

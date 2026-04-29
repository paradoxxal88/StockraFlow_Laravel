{{--
    create-modals.blade.php
    Include via @include wherever the Add buttons live.

    Usage:
      @include('components.modals.create-modals')

    Trigger buttons (example):
      data-modal="modalCreateCategory"
      data-modal="modalCreateSupplier"
      data-modal="modalCreateUser"
--}}



{{-- ──────────────────────────────────────────────
     CREATE CATEGORY MODAL
────────────────────────────────────────────── --}}
<div class="modal-overlay" id="modalCreateCategory" onclick="closeOnOverlay(event, 'modalCreateCategory')">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="createCatTitle">
        <div class="modal-header">
            <h2 id="createCatTitle">Add Category</h2>
            <button class="btn-close-modal" onclick="closeModal('modalCreateCategory')" aria-label="Close">
                <i data-feather="x"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('categories.store') }}">
            @csrf

            <div class="modal-form-group">
                <label>Category Name</label>
                <input type="text" name="name" placeholder="e.g. GPUs, CPUs, RAM" required>
            </div>

            <div class="modal-form-group">
                <label>Description</label>
                <textarea name="description" placeholder="Brief category description..."></textarea>
            </div>

            <div class="modal-form-group">
                <label>Icon</label>
                <div class="icon-picker" id="iconPicker">
                    @php
                        $icons = ['cpu', 'hard-drive', 'monitor', 'server', 'zap', 'package'];
                    @endphp
                    @foreach($icons as $icon)
                        <div class="icon-option {{ $loop->first ? 'selected' : '' }}"
                             onclick="selectIcon(this, '{{ $icon }}')"
                             title="{{ $icon }}">
                            <i data-feather="{{ $icon }}"></i>
                        </div>
                    @endforeach
                </div>
                <input type="hidden" name="icon" id="selectedIcon" value="{{ $icons[0] }}">
            </div>

            <div class="modal-form-group">
                <label>Status</label>
                <div class="status-chips">
                    <span class="status-chip active-chip selected-chip"
                          onclick="selectStatus(this, 'active', 'catStatus')">Active</span>
                    <span class="status-chip inactive-chip"
                          onclick="selectStatus(this, 'inactive', 'catStatus')">Inactive</span>
                </div>
                <input type="hidden" name="status" id="catStatus" value="active">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modalCreateCategory')">Cancel</button>
                <button type="submit" class="btn-modal-primary">
                    <i data-feather="plus"></i> Add Category
                </button>
            </div>
        </form>
    </div>
</div>


{{-- ──────────────────────────────────────────────
     CREATE SUPPLIER MODAL
────────────────────────────────────────────── --}}
<div class="modal-overlay" id="modalCreateSupplier" onclick="closeOnOverlay(event, 'modalCreateSupplier')">
    <div class="modal-box wide" role="dialog" aria-modal="true" aria-labelledby="createSupTitle">
        <div class="modal-header">
            <h2 id="createSupTitle">Add Supplier</h2>
            <button class="btn-close-modal" onclick="closeModal('modalCreateSupplier')" aria-label="Close">
                <i data-feather="x"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('suppliers.store') }}">
            @csrf

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label>Company Name</label>
                    <input type="text" name="company_name" placeholder="e.g. TechDistrib PH" required>
                </div>
                <div class="modal-form-group">
                    <label>Contact Person</label>
                    <input type="text" name="contact_name" placeholder="Full name">
                </div>
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="supplier@company.com">
                </div>
                <div class="modal-form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" placeholder="+63 9XX XXX XXXX">
                </div>
            </div>

            <div class="modal-form-group">
                <label>Address</label>
                <textarea name="address" placeholder="Full business address..." style="min-height:60px;"></textarea>
            </div>

            <div class="modal-form-group">
                <label>Linked Products</label>
                <div class="tag-input-wrap" id="supProductTagWrap" onclick="focusTagInput('supProductInput')">
                    <input
                        type="text"
                        class="tag-type-input"
                        id="supProductInput"
                        placeholder="Type product name…"
                        autocomplete="off"
                        onkeydown="handleTagInput(event, 'supProductTagWrap', 'sup_products[]')"
                    >
                </div>
            </div>

            <div class="modal-form-group">
                <label>Status</label>
                <div class="status-chips">
                    <span class="status-chip active-chip selected-chip"
                          onclick="selectStatus(this, 'active', 'supStatus')">Active</span>
                    <span class="status-chip inactive-chip"
                          onclick="selectStatus(this, 'inactive', 'supStatus')">Inactive</span>
                </div>
                <input type="hidden" name="status" id="supStatus" value="active">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modalCreateSupplier')">Cancel</button>
                <button type="submit" class="btn-modal-primary">
                    <i data-feather="plus"></i> Add Supplier
                </button>
            </div>
        </form>
    </div>
</div>


{{-- ──────────────────────────────────────────────
     CREATE USER MODAL
────────────────────────────────────────────── --}}
<div class="modal-overlay" id="modalCreateUser" onclick="closeOnOverlay(event, 'modalCreateUser')">
    <div class="modal-box wide" role="dialog" aria-modal="true" aria-labelledby="createUserTitle">
        <div class="modal-header">
            <h2 id="createUserTitle">Create User</h2>
            <button class="btn-close-modal" onclick="closeModal('modalCreateUser')" aria-label="Close">
                <i data-feather="x"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            {{-- Avatar preview --}}
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
                <div style="width:52px;height:52px;border-radius:50%;background:#443D99;display:flex;align-items:center;justify-content:center;font-family:'Space Grotesk',sans-serif;font-size:18px;font-weight:700;color:#fff;border:2px solid rgba(68,61,153,0.5);" id="newUserAvatar">?</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.45);">Avatar auto-generated from initials</div>
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" id="newFirstName" placeholder="First name"
                           oninput="updateAvatar()" required>
                </div>
                <div class="modal-form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" id="newLastName" placeholder="Last name"
                           oninput="updateAvatar()" required>
                </div>
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="user@example.com" required>
                </div>
                <div class="modal-form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="username" required>
                </div>
            </div>

            <div class="modal-form-group">
                <label>Role</label>
                <select name="role" id="newUserRole" onchange="updatePermsByRole(this.value)">
                    <option value="staff">Staff</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="modal-form-group">
                <label>Permissions</label>
                <div class="perm-list" id="newUserPerms">
                    <div class="perm-item">
                        <div>
                            <div class="perm-label">View Inventory</div>
                            <div class="perm-sub">Browse all products and categories</div>
                        </div>
                        <label class="toggle">
                            <input type="checkbox" name="perm_view_inventory" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="perm-item">
                        <div>
                            <div class="perm-label">Create Purchase Orders</div>
                            <div class="perm-sub">Draft and submit POs</div>
                        </div>
                        <label class="toggle">
                            <input type="checkbox" name="perm_create_po" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="perm-item">
                        <div>
                            <div class="perm-label">Receive Deliveries</div>
                            <div class="perm-sub">Record incoming stock</div>
                        </div>
                        <label class="toggle">
                            <input type="checkbox" name="perm_receive_delivery" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="perm-item">
                        <div>
                            <div class="perm-label">Record Stock Out</div>
                            <div class="perm-sub">Log deductions and damage</div>
                        </div>
                        <label class="toggle">
                            <input type="checkbox" name="perm_stock_out" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="perm-item" id="permApprove">
                        <div>
                            <div class="perm-label">Approve POs</div>
                            <div class="perm-sub">Admin only — approve / reject</div>
                        </div>
                        <label class="toggle">
                            <input type="checkbox" name="perm_approve_po">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="perm-item" id="permManageUsers">
                        <div>
                            <div class="perm-label">Manage Users</div>
                            <div class="perm-sub">Admin only — create and edit accounts</div>
                        </div>
                        <label class="toggle">
                            <input type="checkbox" name="perm_manage_users">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Set initial password" required>
                </div>
                <div class="modal-form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="Repeat password" required>
                </div>
            </div>

            <div class="modal-form-group">
                <label>Status</label>
                <div class="status-chips">
                    <span class="status-chip active-chip selected-chip"
                          onclick="selectStatus(this, 'active', 'newUserStatus')">Active</span>
                    <span class="status-chip inactive-chip"
                          onclick="selectStatus(this, 'inactive', 'newUserStatus')">Inactive</span>
                </div>
                <input type="hidden" name="status" id="newUserStatus" value="active">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modalCreateUser')">Cancel</button>
                <button type="submit" class="btn-modal-primary">
                    <i data-feather="user-plus"></i> Create User
                </button>
            </div>
        </form>
    </div>
</div>


{{-- ──────────────────────────────────────────────
     SHARED MODAL JS
────────────────────────────────────────────── --}}
<script>
    function openModal(id) {
        document.getElementById(id).classList.add('open');
        feather.replace();
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    function closeOnOverlay(e, id) {
        if (e.target === document.getElementById(id)) closeModal(id);
    }

    // Status chip toggle
    function selectStatus(el, val, hiddenId) {
        const chips = el.closest('.status-chips').querySelectorAll('.status-chip');
        chips.forEach(c => c.classList.remove('selected-chip'));
        el.classList.add('selected-chip');
        document.getElementById(hiddenId).value = val;
    }

    // Icon picker
    function selectIcon(el, icon) {
        document.querySelectorAll('#iconPicker .icon-option').forEach(o => o.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById('selectedIcon').value = icon;
    }

    // Tag input (linked products)
    function focusTagInput(inputId) {
        document.getElementById(inputId).focus();
    }

    function handleTagInput(e, wrapId, inputName) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            const input = e.target;
            const val = input.value.trim().replace(/,$/, '');
            if (!val) return;

            const wrap = document.getElementById(wrapId);
            const tag = document.createElement('span');
            tag.className = 'product-tag';
            tag.innerHTML = `${val} <span class="remove-tag" onclick="removeTag(this)">×</span>`;

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = inputName;
            hidden.value = val;
            tag.appendChild(hidden);

            wrap.insertBefore(tag, input);
            input.value = '';
        }
        if (e.key === 'Backspace' && e.target.value === '') {
            const tags = document.getElementById(wrapId).querySelectorAll('.product-tag');
            if (tags.length) tags[tags.length - 1].remove();
        }
    }

    function removeTag(el) {
        el.closest('.product-tag').remove();
    }

    // Avatar initials preview
    function updateAvatar() {
        const fn = document.getElementById('newFirstName').value;
        const ln = document.getElementById('newLastName').value;
        const initials = (fn.charAt(0) + ln.charAt(0)).toUpperCase() || '?';
        document.getElementById('newUserAvatar').textContent = initials;
    }

    // Role → auto-update permission toggles
    const adminPerms  = ['perm_view_inventory','perm_create_po','perm_receive_delivery','perm_stock_out','perm_approve_po','perm_manage_users'];
    const staffPerms  = ['perm_view_inventory','perm_create_po','perm_receive_delivery','perm_stock_out'];
    const adminOnlyEl = ['permApprove','permManageUsers'];

    function updatePermsByRole(role) {
        const form = document.getElementById('modalCreateUser');
        const isAdmin = role === 'admin';

        adminPerms.forEach(name => {
            const cb = form.querySelector(`[name="${name}"]`);
            if (cb) cb.checked = isAdmin ? true : staffPerms.includes(name);
        });

        adminOnlyEl.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.style.opacity = isAdmin ? '1' : '0.4';
        });
    }

    // Wire "Add" buttons (data-modal attribute)
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-modal]').forEach(btn => {
            btn.addEventListener('click', () => openModal(btn.dataset.modal));
        });
        feather.replace();
    });

    // ESC to close any open modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.open').forEach(m => m.classList.remove('open'));
        }
    });
</script>

@foreach($users as $user)
<div class="modal fade" id="editUserModal{{ $user->id }}"
     tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#27255D;border:1.5px solid #6B5FBF;border-radius:14px;color:#fff;">

            <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.12);padding:20px;">
                <h5 class="modal-title" style="font-family:'Audiowide',sans-serif;font-size:.95rem;margin:0;">
                    Edit User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf
                @method('PATCH')

                <div class="modal-body" style="padding:20px;">

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                        <div>
                            <label class="modal-label">First Name</label>
                            <input type="text" name="first_name"
                                   value="{{ $user->first_name }}"
                                   class="modal-textarea"
                                   style="height:42px;padding:0 14px;resize:none;"
                                   required>
                        </div>
                        <div>
                            <label class="modal-label">Last Name</label>
                            <input type="text" name="last_name"
                                   value="{{ $user->last_name }}"
                                   class="modal-textarea"
                                   style="height:42px;padding:0 14px;resize:none;"
                                   required>
                        </div>
                    </div>

                    <div style="margin-bottom:16px;">
                        <label class="modal-label">Email</label>
                        <input type="email" name="email"
                               value="{{ $user->email }}"
                               class="modal-textarea"
                               style="height:42px;padding:0 14px;resize:none;"
                               required>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                        <div>
                            <label class="modal-label">Role</label>
                            <select name="role" class="modal-textarea" style="height:42px;padding:0 14px;">
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}
                                        style="background:#27255D;">Admin</option>
                                <option value="staff" {{ $user->role === 'staff' ? 'selected' : '' }}
                                        style="background:#27255D;">Staff</option>
                            </select>
                        </div>
                        <div>
                            <label class="modal-label">Status</label>
                            <select name="status" class="modal-textarea" style="height:42px;padding:0 14px;">
                                <option value="active"   {{ $user->status === 'active'   ? 'selected' : '' }}
                                        style="background:#27255D;">Active</option>
                                <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}
                                        style="background:#27255D;">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom:16px;">
                        <label class="modal-label">
                            New Password
                            <span style="font-weight:400;text-transform:none;letter-spacing:0;color:rgba(200,196,231,0.4);">
                                — leave blank to keep current
                            </span>
                        </label>
                        <input type="password" name="password"
                               class="modal-textarea"
                               style="height:42px;padding:0 14px;resize:none;"
                               autocomplete="new-password">
                    </div>

                    <div>
                        <label class="modal-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation"
                               class="modal-textarea"
                               style="height:42px;padding:0 14px;resize:none;"
                               autocomplete="new-password">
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

@extends('layouts.app')

@section('title', 'My Account')

@section('content')
<div class="account-page">

<div class="page-header">
    <h1>My Account</h1>
    <p>Manage your profile, password, and preferences.</p>
</div>

<div class="account-grid">

    {{-- ── LEFT COLUMN ── --}}
    <div class="left-col">

        {{-- Profile Info --}}
        <div class="card">
            <div class="card-title">Profile Info</div>

            <div class="avatar-section">
                <div>
                    @if(auth()->user()->avatar)
                    <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Avatar" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid rgba(68,61,153,0.5);">
                    @else
                    <div class="avatar-circle" id="avatarInitials">
                        {{ strtoupper(substr(auth()->user()->first_name ?? 'U', 0, 1)) . strtoupper(substr(auth()->user()->last_name ?? '', 0, 1)) }}
                    </div>
                    @endif
                </div>
                <div class="avatar-info">
                    <div class="name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                    <span class="role-badge {{ auth()->user()->role }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                    <div>
                        <form id="avatarForm" action="{{ route('account.update.avatar') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <label for="avatarInput" class="btn-change-avatar" style="cursor:pointer; display:inline-block; margin:0;">
                                Change Avatar
                            </label>
                            <input type="file" name="avatar" id="avatarInput" style="display:none;" accept="image/*" onchange="document.getElementById('avatarForm').submit()">
                        </form>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('account.update.profile') }}" id="profileForm">
                @csrf
                @method('PATCH')

                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name', auth()->user()->first_name) }}" placeholder="First name" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name', auth()->user()->last_name) }}" placeholder="Last name" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" value="{{ auth()->user()->username }}" readonly>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">Save Changes</button>
                    <div class="saved-chip" id="profileSaved">
                        <i data-feather="check"></i> Saved
                    </div>
                </div>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="card">
            <div class="card-title">Change Password</div>

            <form method="POST" action="{{ route('account.update.password') }}" id="passwordForm">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" placeholder="Current password" required>
                </div>

                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="password" id="newPassword" placeholder="New password" required oninput="checkStrength(this.value)">
                    <div class="strength-bar">
                        <span id="s1"></span><span id="s2"></span><span id="s3"></span>
                    </div>
                    <div class="strength-label" id="strengthLabel">—</div>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="Confirm password" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">Update Password</button>
                    <div class="saved-chip" id="pwSaved">
                        <i data-feather="check"></i> Updated
                    </div>
                </div>
            </form>
        </div>

    </div>

    {{-- ── RIGHT COLUMN ── --}}
    <div class="right-col">

        {{-- Account Details --}}
        <div class="card">
            <div class="card-title">Account Details</div>

            <div class="detail-row">
                <span class="detail-label">Role</span>
                <span class="role-badge {{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value" style="color:#9CD465;">Active</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Member Since</span>
                <span class="detail-value">{{ auth()->user()->created_at->format('M d, Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Last Login</span>
                <span class="detail-value">{{ auth()->user()->last_login_at ? auth()->user()->last_login_at->diffForHumans() : '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total Actions</span>
                <span class="detail-value">{{ auth()->user()->stockMovements()->count() }}</span>
            </div>
        </div>

        {{-- Active Sessions --}}
        <!-- 
        <div class="card">
            <div class="card-title">Active Sessions</div>

            <div class="session-item">
                <div class="session-info">
                    <div class="session-name">Chrome · Windows</div>
                    <div class="session-meta">Current session</div>
                </div>
                <span class="session-current">Current</span>
            </div>
        </div>
        -->



    </div>

</div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        feather.replace();

        @if(session('profile_saved'))
            showChip('profileSaved');
        @endif
        @if(session('password_saved'))
            showChip('pwSaved');
        @endif
    });

    function showChip(chipId) {
        const chip = document.getElementById(chipId);
        if (!chip) return;
        chip.classList.add('show');
        feather.replace();
        setTimeout(() => chip.classList.remove('show'), 2500);
    }

    function checkStrength(val) {
        const s1 = document.getElementById('s1');
        const s2 = document.getElementById('s2');
        const s3 = document.getElementById('s3');
        const lbl = document.getElementById('strengthLabel');
        const colors = { weak: '#F5A0A0', fair: '#E8B931', strong: '#9CD465' };
        const labels = { weak: 'Weak', fair: 'Fair', strong: 'Strong' };

        let score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const level = score <= 1 ? 'weak' : score === 2 ? 'fair' : 'strong';
        const c = colors[level];

        s1.style.background = val.length > 0 ? c : 'rgba(255,255,255,0.15)';
        s2.style.background = score >= 2 ? c : 'rgba(255,255,255,0.15)';
        s3.style.background = score >= 3 ? c : 'rgba(255,255,255,0.15)';
        lbl.textContent  = val.length > 0 ? labels[level] : '—';
        lbl.style.color  = val.length > 0 ? c : 'rgba(255,255,255,0.4)';
    }

    function savePref(key, value) {
        fetch('{{ route("account.update.prefs") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ [key]: value })
        });
    }
</script>
@endpush

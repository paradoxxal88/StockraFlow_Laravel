@extends('layouts.app')

@section('title', 'My Account')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account — StockraFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --canvas: #C8C4E7;
            --card:   rgba(113,104,195,0.70);
            --cta:    #443D99;
            --hover:  #7168C3;
            --border: rgba(68,61,153,0.5);
            --shadow: 10px 10px 4px rgba(0,0,0,0.2);
            --ink:    #0D0D20;
            --muted:  rgba(13,13,32,0.45);
            --white8: rgba(255,255,255,0.08);
            --white20: rgba(255,255,255,0.2);
            --white60: rgba(255,255,255,0.6);
            --danger-bg: rgba(163,45,45,0.12);
            --danger:    #A32D2D;
            --success-bg: rgba(59,109,17,0.15);
            --success:    #3B6D11;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--canvas);
            color: var(--ink);
            padding: 24px 24px 48px;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-family: 'Audiowide', sans-serif;
            font-size: 24px;
            color: var(--ink);
        }

        .page-header p {
            font-size: 13px;
            color: var(--muted);
            margin-top: 4px;
        }

        /* ── LAYOUT ── */
        .account-grid {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 20px;
            align-items: start;
        }

        /* ── CARDS ── */
        .card {
            background: var(--card);
            border: 2px solid var(--border);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 24px;
            margin-bottom: 20px;
        }

        .card:last-child { margin-bottom: 0; }

        .card-title {
            font-family: 'Audiowide', sans-serif;
            font-size: 14px;
            color: #fff;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(255,255,255,1);
        }

        /* ── AVATAR SECTION ── */
        .avatar-section {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
        }

        .avatar-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: var(--cta);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            border: 2px solid var(--border);
        }

        .avatar-info .name {
            font-family: 'Audiowide', sans-serif;
            font-size: 16px;
            color: #fff;
        }

        .role-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 5px;
        }

        .role-badge.admin {
            background: rgba(68,61,153,0.6);
            color: #C8C4E7;
        }

        .role-badge.staff {
            background: rgba(24,95,165,0.3);
            color: #85B7EB;
        }

        .btn-change-avatar {
            margin-top: 8px;
            background: rgba(255,255,255,0.12);
            border: 1.5px solid rgba(255,255,255,0.25);
            border-radius: 8px;
            padding: 6px 14px;
            color: rgba(255,255,255,0.7);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-change-avatar:hover {
            background: rgba(255,255,255,0.2);
            color: #fff;
        }

        /* ── FORM ── */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.75);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            background: rgba(255,255,255,0.1);
            border: 1.5px solid rgba(255,255,255,0.2);
            border-radius: 5px;
            padding: 10px 12px;
            color: #fff;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 13px;
            outline: none;
            transition: border-color 0.15s;
        }

        .form-group input[readonly] {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .form-group input:focus:not([readonly]),
        .form-group select:focus {
            border-color: rgba(255,255,255,0.6);
            background: rgba(255,255,255,0.15);
        }

        .form-group input::placeholder { color: rgba(255,255,255,0.25); }

        /* password strength */
        .strength-bar {
            display: flex;
            gap: 4px;
            margin-top: 6px;
        }

        .strength-bar span {
            flex: 1;
            height: 3px;
            border-radius: 2px;
            background: rgba(255,255,255,0.15);
            transition: background 0.25s;
        }

        .strength-label {
            font-size: 11px;
            margin-top: 4px;
            color: rgba(255,255,255,0.4);
        }

        /* actions row */
        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
        }

        .btn-save {
            padding: 10px 22px;
            background: var(--cta);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-save:hover { background: #3a3488; }

        .saved-chip {
            padding: 6px 14px;
            background: var(--success-bg);
            border: 1px solid rgba(59,109,17,0.4);
            border-radius: 20px;
            color: #9CD465;
            font-size: 12px;
            font-weight: 600;
            display: none;
            align-items: center;
            gap: 6px;
        }

        .saved-chip.show {
            display: flex;
            animation: fadeIn 0.2s ease;
        }

        .saved-chip i[data-feather] {
            width: 12px; height: 12px; stroke: #9CD465;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(3px); } to { opacity: 1; transform: translateY(0); } }

        /* ── RIGHT COLUMN ── */
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid var(--white8);
        }

        .detail-row:last-child { border-bottom: none; }

        .detail-label {
            font-size: 12px;
            color: rgba(255,255,255,0.65);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .detail-value {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
        }

        /* sessions */
        .session-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid var(--white8);
        }

        .session-item:last-child { border-bottom: none; }

        .session-info .session-name {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
        }

        .session-info .session-meta {
            font-size: 12px;
            color: rgba(255,255,255,0.60);
            margin-top: 2px;
        }

        .session-current {
            font-size: 12px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            background: rgba(59,109,17,0.35);
            color: #9CD465;
        }

        .btn-revoke {
            padding: 5px 12px;
            background: var(--danger-bg);
            border: 1px solid rgba(163,45,45,0.3);
            border-radius: 8px;
            color: #F5A0A0;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Space Grotesk', sans-serif;
            transition: background 0.15s;
        }

        .btn-revoke:hover { background: rgba(163,45,45,0.2); }

        /* preferences */
        .pref-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid var(--white8);
        }

        .pref-row:last-child { border-bottom: none; }

        .pref-label {
            font-size: 12px;
            color: rgba(255,255,255,0.7);
        }

        .pref-row select {
            background: rgba(255,255,255,0.1);
            border: 1.5px solid rgba(255,255,255,0.2);
            border-radius: 5px;
            padding: 5px 8px;
            color: #fff;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            outline: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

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
                    <div class="avatar-circle" id="avatarInitials">
                        {{ strtoupper(substr(auth()->user()->first_name ?? 'U', 0, 1)) . strtoupper(substr(auth()->user()->last_name ?? '', 0, 1)) }}
                    </div>
                </div>
                <div class="avatar-info">
                    <div class="name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                    <span class="role-badge {{ auth()->user()->role }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                    <div>
                        <button class="btn-change-avatar" type="button">Change Avatar</button>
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
                    <button type="button" class="btn-save" onclick="submitForm('profileForm', 'profileSaved')">Save Changes</button>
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
                    <button type="button" class="btn-save" onclick="submitForm('passwordForm', 'pwSaved')">Update Password</button>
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
        <div class="card">
            <div class="card-title">Active Sessions</div>

            <div class="session-item">
                <div class="session-info">
                    <div class="session-name">Chrome · Windows</div>
                    <div class="session-meta">Current session</div>
                </div>
                <span class="session-current">Current</span>
            </div>

            {{-- Placeholder for other sessions; wire with session management in production --}}
            {{-- Example:
            @foreach ($otherSessions as $session)
            <div class="session-item">
                <div class="session-info">
                    <div class="session-name">{{ $session->browser }} · {{ $session->platform }}</div>
                    <div class="session-meta">Last active {{ $session->last_active }}</div>
                </div>
                <form method="POST" action="{{ route('account.sessions.revoke', $session->id) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-revoke">Revoke</button>
                </form>
            </div>
            @endforeach
            --}}
        </div>

        {{-- Preferences --}}
        <div class="card">
            <div class="card-title">Preferences</div>

            <div class="pref-row">
                <span class="pref-label">Rows per page</span>
                <select name="rows_per_page" onchange="savePref('rows_per_page', this.value)">
                    <option value="10" {{ auth()->user()->per_page == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ auth()->user()->per_page == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ auth()->user()->per_page == 50 ? 'selected' : '' }}>50</option>
                </select>
            </div>

            <div class="pref-row">
                <span class="pref-label">Timezone</span>
                <select name="timezone" onchange="savePref('timezone', this.value)">
                    <option value="Asia/Manila" {{ auth()->user()->timezone == 'Asia/Manila' ? 'selected' : '' }}>Asia/Manila (PHT)</option>
                    <option value="UTC" {{ auth()->user()->timezone == 'UTC' ? 'selected' : '' }}>UTC</option>
                    <option value="America/New_York" {{ auth()->user()->timezone == 'America/New_York' ? 'selected' : '' }}>US Eastern</option>
                </select>
            </div>
        </div>

    </div>

</div>

<script>
    feather.replace();

    function submitForm(formId, chipId) {
        document.getElementById(formId).submit();
    }

    // Show saved chip driven by server-side flash
    document.addEventListener('DOMContentLoaded', function () {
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

    // Password strength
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

        const level = score === 0 ? 'weak' : score === 1 ? 'weak' : score === 2 ? 'fair' : 'strong';
        const c = colors[level];

        s1.style.background = val.length > 0 ? c : 'rgba(255,255,255,0.15)';
        s2.style.background = score >= 2 ? c : 'rgba(255,255,255,0.15)';
        s3.style.background = score >= 3 ? c : 'rgba(255,255,255,0.15)';
        lbl.textContent = val.length > 0 ? labels[level] : '—';
        lbl.style.color = val.length > 0 ? c : 'rgba(255,255,255,0.4)';
    }

    // Pref save (AJAX or form)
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

</body>
</html>
@endsection
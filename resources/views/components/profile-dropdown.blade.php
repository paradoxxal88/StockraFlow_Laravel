{{-- resources/views/components/profile-dropdown.blade.php --}}
{{-- Profile dropdown — triggered from topbar profile icon --}}
{{-- Usage: @include('components.profile-dropdown') in topbar/layout --}}

<div class="profile-dropdown" id="profileDropdown">

  {{-- Profile header --}}
  <div class="profile-header">
    <div class="profile-avatar">
      {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name, 0, 1)) }}
    </div>
    <div class="profile-info">
      <div class="profile-name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
      <div class="profile-role">
        @if(auth()->user()->role === 'admin')
          <span class="role-badge admin">Admin</span>
        @else
          <span class="role-badge staff">Staff</span>
        @endif
      </div>
    </div>
  </div>

  {{-- Divider --}}
  <div class="profile-divider"></div>

  {{-- Menu items --}}
  <div class="profile-menu">
    
    {{-- My Account --}}
    <a href="{{ route('account.edit') }}" class="profile-menu-item">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
      <span>My Account</span>
    </a>

  </div>

  {{-- Divider --}}
  <div class="profile-divider"></div>

  {{-- Logout --}}
  <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
    @csrf
    <button type="submit" class="profile-logout">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
      <span>Logout</span>
    </button>
  </form>

</div>

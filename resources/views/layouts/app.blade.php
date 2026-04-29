<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <title>{{ config('app.name', 'StockraFlow') }} — @yield('title')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="{{ asset('css/stockraflow.css') }}" rel="stylesheet"/>
  @stack('styles')
</head>
<body>

@php
  $invOpen = request()->routeIs('inventory.*', 'products.*', 'categories.*');
@endphp

<!-- ════════════════════════════════
     SIDEBAR
════════════════════════════════ -->
<div class="sidebar">

  <div class="sidebar-header">
    <img class="logo-img" src="{{ asset('images/Logo.png') }}" alt="StockraFlow Logo"/>
    <div class="brand-name">STOCKRA<span>FLOW</span></div>
  </div>

  <nav class="sidebar-nav">

    <span class="rail-label">MENU</span>
    <a href="{{ route('dashboard') }}"
       class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <svg width="16" height="16" viewBox="0 0 24 24">
        <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/>
        <path d="M9 21V12h6v9"/>
      </svg>
      <span class="nav-text">Dashboard</span>
    </a>

    <span class="rail-label">PAGES</span>
    <a href="#" id="inventoryToggle"
       class="nav-item {{ $invOpen ? 'active' : '' }}"
       onclick="toggleInventory(event)">
      <svg width="16" height="16" viewBox="0 0 24 24">
        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
        <path d="M2 17l10 5 10-5"/>
        <path d="M2 12l10 5 10-5"/>
      </svg>
      <span class="nav-text">Inventory</span>
      <span class="chevron-wrap {{ $invOpen ? 'open' : '' }}" id="chevronWrap">
        <svg width="14" height="14" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
      </span>
    </a>

    <ul class="sub-nav {{ $invOpen ? 'open' : '' }}" id="inventorySubNav">
      @php $lowStockCount = \App\Models\Product::whereIn('status', ['low_stock', 'out_of_stock'])->count(); @endphp
      <li>
        <a href="{{ route('inventory.index') }}"
           class="{{ request()->routeIs('inventory.index') ? 'active' : '' }}">
          All Products
        </a>
      </li>
      <li>
        <a href="{{ route('categories.index') }}"
           class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
          Categories
        </a>
      </li>
      <li>
        <a href="{{ route('inventory.low-stock') }}"
           class="{{ request()->routeIs('inventory.low-stock') ? 'active' : '' }}">
          Low Stock
          @if($lowStockCount > 0)
            <span class="nav-badge">{{ $lowStockCount }}</span>
          @endif
        </a>
      </li>
    </ul>

    <a href="{{ route('purchase-orders.index') }}"
       class="nav-item {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}">
      <svg width="16" height="16" viewBox="0 0 24 24">
        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
      </svg>
      <span class="nav-text">Purchase Orders</span>
      @php $pendingPos = \App\Models\PurchaseOrder::where('status', 'submitted')->count(); @endphp
      @if($pendingPos > 0)
        <span class="nav-badge">{{ $pendingPos }}</span>
      @endif
    </a>

    <a href="{{ route('deliveries.index') }}"
       class="nav-item {{ request()->routeIs('deliveries.*') ? 'active' : '' }}">
      <svg width="16" height="16" viewBox="0 0 24 24">
        <rect x="1" y="3" width="15" height="13" rx="1"/>
        <path d="M16 8h4l3 5v3h-7V8z"/>
        <circle cx="5.5" cy="18.5" r="2.5"/>
        <circle cx="18.5" cy="18.5" r="2.5"/>
      </svg>
      <span class="nav-text">Deliveries</span>
    </a>

    <a href="{{ route('reports.index') }}"
       class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
      <svg width="16" height="16" viewBox="0 0 24 24">
        <path d="M21.21 15.89A10 10 0 1 1 8 2.83"/>
        <path d="M22 12A10 10 0 0 0 12 2v10z"/>
      </svg>
      <span class="nav-text">Reports</span>
    </a>

    @if(auth()->user()->role === 'admin')
      <span class="rail-label">MANAGEMENT</span>
      <a href="{{ route('suppliers.index') }}"
         class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
          <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        <span class="nav-text">Suppliers</span>
      </a>
      <a href="{{ route('users.index') }}"
         class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
          <polyline points="16 11 18 13 22 9"/>
        </svg>
        <span class="nav-text">Users</span>
      </a>
    @endif

  </nav>

  <div class="sidebar-footer">
    <div class="logout-rule"></div>
    <form method="POST" action="{{ route('logout') }}" style="width:100%;">
      @csrf
      <button type="submit" class="nav-item item-logout">
        <svg width="16" height="16" viewBox="0 0 24 24">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        <span class="nav-text">Log Out</span>
      </button>
    </form>
  </div>

</div>

<!-- ════════════════════════════════
     TOPBAR
════════════════════════════════ -->
<div class="topbar">
  <button class="topbar-hamburger" aria-label="Toggle sidebar" onclick="toggleSidebar()">
    <svg width="24" height="24" viewBox="0 0 24 24">
      <line x1="3" y1="6"  x2="21" y2="6"/>
      <line x1="3" y1="10" x2="21" y2="10"/>
      <line x1="3" y1="14" x2="21" y2="14"/>
      <line x1="3" y1="18" x2="21" y2="18"/>
    </svg>
  </button>

  <form method="GET" action="" class="topbar-search" onsubmit="this.action=window.location.pathname;">
    <input type="text" name="search" placeholder="@yield('search-placeholder', 'Search...')"
           value="{{ request('search') }}"/>
    <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24">
      <circle cx="11" cy="11" r="8"/>
      <line x1="21" y1="21" x2="16.65" y2="16.65"/>
    </svg>
  </form>

  <div class="topbar-right">
    <div class="topbar-notif" style="position:relative;">
      <button id="bell-btn" class="tb-bell" aria-label="Notifications" style="background:none;border:none;cursor:pointer;padding:0;display:flex;align-items:center;position:relative;">
        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
          <path d="M13.73 21a2 2 0 01-3.46 0"/>
        </svg>
        <span id="bell-badge" class="tb-badge" style="display:none;position:absolute;top:-4px;right:-4px;min-width:16px;height:16px;background:#BF6A02;border-radius:8px;font-family:'Space Grotesk',sans-serif;font-size:11px;font-weight:700;color:#fff;display:none;align-items:center;justify-content:center;padding:0 3px;">0</span>
      </button>

      <div id="notif-dropdown" class="notif-dropdown">
        <div class="notif-dropdown-header">
          <span class="notif-dropdown-title">Notifications</span>
          <a href="#" id="mark-all-read" class="notif-mark-all">Mark all read</a>
        </div>
        <div id="notif-list" class="notif-list">
          <div class="notif-empty">Loading…</div>
        </div>
      </div>
    </div>

    <a href="{{ route('account.show') }}" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
      <div class="avatar-circle">
        @if(auth()->user()->first_name)
          {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name ?? '', 0, 1)) }}
        @else
          {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        @endif
      </div>

      <div class="user-info">
        <div class="user-name">
          @if(auth()->user()->first_name)
            {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}
          @else
            {{ auth()->user()->name }}
          @endif
        </div>
        <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
      </div>

      <svg class="topbar-chevron" viewBox="0 0 24 24">
        <polyline points="6 9 12 15 18 9"/>
      </svg>
    </a>
  </div>
</div>

<!-- ════════════════════════════════
     MAIN CONTENT
════════════════════════════════ -->
<div class="main-content">

  @yield('content')

</div>

<!-- ════════════════════════════════
     UNIVERSAL DELETE MODAL
════════════════════════════════ -->
<div id="deleteModal" class="modal-overlay" onclick="if(event.target===this)closeDeleteModal()">
  <div class="modal-box" style="max-width:440px;">
    <div class="modal-title">Confirm Delete</div>
    <div class="modal-sub" id="deleteModalItemName" style="color:#F5A0A0;min-height:1.2em;"></div>
    <p style="font-family:'Space Grotesk',sans-serif;font-size:.82rem;color:rgba(200,196,231,0.70);margin-bottom:24px;">
      This action is permanent and cannot be undone.
    </p>
    <form id="deleteModalForm" method="POST">
      @csrf
      @method('DELETE')
      <div class="modal-actions">
        <button type="button" class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
        <button type="submit" class="btn-danger-confirm">Delete</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/feather-icons"></script>
<script>
  /* ── Sidebar collapse ── */
  function toggleSidebar() {
    document.body.classList.toggle('sidebar-collapsed');
    localStorage.setItem('sidebar_collapsed',
      document.body.classList.contains('sidebar-collapsed') ? '1' : '0');
  }

  document.addEventListener('DOMContentLoaded', function () {
    if (localStorage.getItem('sidebar_collapsed') === '1') {
      document.body.classList.add('sidebar-collapsed');
    }
  });

  /* ── Inventory submenu ── */
  function toggleInventory(e) {
    e.preventDefault();
    document.getElementById('inventorySubNav').classList.toggle('open');
    document.getElementById('chevronWrap').classList.toggle('open');
  }

  /* ── Universal delete modal ── */
  function openDeleteModal(url, name) {
    document.getElementById('deleteModalItemName').textContent = name;
    document.getElementById('deleteModalForm').action = url;
    document.getElementById('deleteModal').classList.add('open');
  }
  function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
  }
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-delete-url]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        openDeleteModal(btn.dataset.deleteUrl, btn.dataset.itemName || '');
      });
    });
  });
</script>
@stack('scripts')


<script>
document.addEventListener('DOMContentLoaded', function () {
  const bellBtn    = document.getElementById('bell-btn');
  const bellBadge  = document.getElementById('bell-badge');
  const dropdown   = document.getElementById('notif-dropdown');
  const notifList  = document.getElementById('notif-list');
  const markAllBtn = document.getElementById('mark-all-read');
  const csrfToken  = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  if (!bellBtn || !dropdown) return;

  const typeConfig = {
    po_approved:       { label: 'PO Approved',      cls: 'notif-success' },
    po_rejected:       { label: 'PO Rejected',       cls: 'notif-danger'  },
    po_submitted:      { label: 'PO Submitted',      cls: 'notif-info'    },
    low_stock:         { label: 'Low Stock Alert',   cls: 'notif-warning' },
    delivery_received: { label: 'Delivery Received', cls: 'notif-purple'  },
  };

  function loadFeed() {
    fetch('/notifications/feed', {
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
      if (data.unread_count > 0) {
        bellBadge.textContent = data.unread_count;
        bellBadge.style.display = 'flex';
      } else {
        bellBadge.style.display = 'none';
      }

      notifList.innerHTML = '';
      if (data.notifications.length === 0) {
        notifList.innerHTML = '<div class="notif-empty">No notifications</div>';
        return;
      }

      data.notifications.forEach(n => {
        const cfg  = typeConfig[n.type] || { label: n.type, cls: '' };
        const item = document.createElement('a');
        item.href  = n.url;
        item.className = 'notif-item' + (n.read ? '' : ' notif-unread');
        item.dataset.id = n.id;
        item.innerHTML = `
          <div class="notif-accent ${cfg.cls}"></div>
          <div class="notif-body">
            <div class="notif-label">${cfg.label}</div>
            <div class="notif-message">${n.message}</div>
            <div class="notif-time">${n.created_at}</div>
          </div>
          ${!n.read ? '<div class="notif-dot"></div>' : ''}
        `;

        item.addEventListener('click', function (e) {
          if (!n.read) {
            e.preventDefault();
            fetch(`/notifications/${n.id}/read`, {
              method: 'PATCH',
              headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
              }
            }).then(() => {
              item.classList.remove('notif-unread');
              item.querySelector('.notif-dot')?.remove();
              const current = parseInt(bellBadge.textContent) || 0;
              if (current <= 1) {
                bellBadge.style.display = 'none';
              } else {
                bellBadge.textContent = current - 1;
              }
              window.location.href = n.url;
            });
          }
        });

        notifList.appendChild(item);
      });
    })
    .catch(() => {
      notifList.innerHTML = '<div class="notif-empty">Failed to load.</div>';
    });
  }

  bellBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    const isOpen = dropdown.classList.toggle('open');
    if (isOpen) loadFeed();
    document.getElementById('profile-dropdown')?.classList.remove('open');
  });

  markAllBtn?.addEventListener('click', function (e) {
    e.preventDefault();
    fetch('/notifications/read-all', {
      method: 'PATCH',
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      }
    }).then(() => {
      bellBadge.style.display = 'none';
      document.querySelectorAll('.notif-unread').forEach(el => {
        el.classList.remove('notif-unread');
        el.querySelector('.notif-dot')?.remove();
      });
    });
  });

  document.addEventListener('click', function (e) {
    if (!dropdown.contains(e.target) && e.target !== bellBtn) {
      dropdown.classList.remove('open');
    }
  });

  loadFeed();
});
</script>

{{-- ============================================================
     Flash Toast — StockraFlow
     Supports: success | error | warning | info
     ============================================================ --}}

@if (session()->hasAny(['success', 'error', 'warning', 'info']))
<div id="sf-toast-wrapper"
     aria-live="polite"
     aria-atomic="true"
     style="
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
     ">

    @foreach (['success' => ['#3B6D11','#EAF3DE','check-circle'],
               'error'   => ['#A32D2D','#FCEBEB','x-circle'],
               'warning' => ['#854F0B','#FAEEDA','alert-triangle'],
               'info'    => ['#185FA5','#E6F1FB','info']]
              as $type => [$color, $bg, $icon])

        @if (session($type))
        <div class="sf-toast sf-toast--{{ $type }}"
             role="alert"
             style="
                pointer-events: auto;
                display: flex;
                align-items: flex-start;
                gap: 10px;
                padding: 14px 18px;
                background: {{ $bg }};
                border: 1.5px solid {{ $color }}44;
                border-left: 4px solid {{ $color }};
                border-radius: 10px;
                box-shadow: 6px 6px 4px rgba(0,0,0,0.15);
                min-width: 280px;
                max-width: 420px;
                font-family: 'Space Grotesk', sans-serif;
                font-size: 13px;
                color: {{ $color }};
                animation: sf-toast-in 0.18s ease-out forwards;
             ">

            {{-- Feather icon --}}
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="18" height="18"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="{{ $color }}"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 style="flex-shrink:0; margin-top:1px;"
                 aria-hidden="true">
                @if ($icon === 'check-circle')
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                @elseif ($icon === 'x-circle')
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                @elseif ($icon === 'alert-triangle')
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                @else {{-- info --}}
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                @endif
            </svg>

            {{-- Message --}}
            <span style="flex:1; line-height:1.45; font-weight:500;">
                {{ session($type) }}
            </span>

            {{-- Dismiss button --}}
            <button onclick="this.closest('.sf-toast').remove()"
                    aria-label="Dismiss"
                    style="
                        background: none;
                        border: none;
                        cursor: pointer;
                        padding: 0;
                        color: {{ $color }};
                        opacity: 0.6;
                        flex-shrink: 0;
                        line-height: 1;
                    ">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="14" height="14"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2.5"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        @endif

    @endforeach

</div>


<script>
(function () {
    const DURATION = 4500;
    document.querySelectorAll('.sf-toast').forEach(function (el) {
        setTimeout(function () {
            el.style.animation = 'sf-toast-out 0.18s ease-in forwards';
            el.addEventListener('animationend', function () { el.remove(); }, { once: true });
        }, DURATION);
    });
})();
</script>
@endif

</body>
</html>

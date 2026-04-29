{{-- resources/views/components/notification-dropdown.blade.php --}}
{{-- Notification dropdown — triggered from topbar bell icon --}}
{{-- Usage: @include('components.notification-dropdown') in topbar/layout --}}

@php
  $notifications = auth()->user()->notifications()->latest()->limit(10)->get();
  $unreadCount = auth()->user()->notifications()->where('read_at', null)->count();
@endphp

<div class="notification-dropdown" id="notificationDropdown">
  
  {{-- Dropdown header --}}
  <div class="notification-header">
    <div style="font-family: 'Space Grotesk', sans-serif; font-size: 12px; font-weight: 600; color: #fff;">
      Notifications
    </div>
    @if($unreadCount > 0)
    <button type="button" class="mark-all-read-btn" onclick="markAllNotificationsRead()">
      Mark all read
    </button>
    @endif
  </div>

  {{-- Notification divider --}}
  <div class="notification-divider"></div>

  {{-- Notifications list --}}
  <div class="notification-list">
    @forelse($notifications as $notification)
    <div class="notification-item {{ is_null($notification->read_at) ? 'unread' : '' }}"
         data-notification-id="{{ $notification->id }}">
      
      {{-- Notification content --}}
      <div class="notification-content">
        <div class="notification-title">
          @if($notification->type === 'po_approved')
            PO Approved
          @elseif($notification->type === 'po_rejected')
            PO Rejected
          @elseif($notification->type === 'po_submitted')
            PO Submitted
          @elseif($notification->type === 'low_stock')
            Low Stock Alert
          @elseif($notification->type === 'delivery_received')
            Delivery Received
          @endif
        </div>
        <div class="notification-message">
          {{ $notification->data['message'] ?? 'New notification' }}
        </div>
        <div class="notification-time">
          {{ $notification->created_at->diffForHumans() }}
        </div>
      </div>

      {{-- Unread indicator --}}
      @if(is_null($notification->read_at))
      <div class="notification-unread-dot"></div>
      @endif

    </div>
    @empty
    <div class="notification-empty">
      No notifications yet.
    </div>
    @endforelse
  </div>

  {{-- Dropdown footer --}}
  <div class="notification-divider"></div>
  <div class="notification-footer">
    <a href="{{ route('notifications.index') }}" class="notification-view-all">
      View all notifications
    </a>
  </div>

</div>



<script>
  function markAllNotificationsRead() {
    document.querySelectorAll('.notification-item.unread').forEach(item => {
      const notificationId = item.dataset.notificationId;
      fetch(`/notifications/${notificationId}/read`, {
        method: 'PATCH',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Content-Type': 'application/json'
        }
      }).then(() => {
        item.classList.remove('unread');
        item.querySelector('.notification-unread-dot')?.remove();
      });
    });
  }

  // Mark individual notification as read on click
  document.querySelectorAll('.notification-item.unread').forEach(item => {
    item.addEventListener('click', function(e) {
      if (!e.target.closest('button')) {
        const notificationId = this.dataset.notificationId;
        fetch(`/notifications/${notificationId}/read`, {
          method: 'PATCH',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
          }
        }).then(() => {
          this.classList.remove('unread');
          this.querySelector('.notification-unread-dot')?.remove();
        });
      }
    });
  });
</script>
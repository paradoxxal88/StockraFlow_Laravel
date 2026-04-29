@extends('layouts.app')

@section('title', 'Users')

@push('styles')
<style>
  .users-table { width: 100%; border-collapse: collapse; }
  .users-table thead { background: #443D99; }
  .users-table thead th {
    padding: 8px 14px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    color: #fff;
    border-bottom: 1px solid #fff;
    text-align: left;
  }
  .users-table tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.08);
    transition: background .12s;
  }
  .users-table tbody tr:hover { background: rgba(255,255,255,0.05); }
  .users-table tbody td {
    padding: 9px 14px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 10px;
    color: #fff;
  }

  .user-avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    background: rgba(113,104,195,0.4);
    border: 1.5px solid rgba(113,104,195,0.6);
    border-radius: 50%;
    font-family: 'Audiowide', sans-serif;
    font-size: 12px;
    font-weight: 400;
    color: #9CD465;
    margin-right: 8px;
  }

  .role-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 9px;
    font-weight: 600;
    text-transform: uppercase;
  }
  .role-admin {
    background: rgba(156, 212, 101, 0.15);
    color: #9CD465;
    border: 1px solid rgba(156, 212, 101, 0.3);
  }
  .role-staff {
    background: rgba(133, 183, 235, 0.15);
    color: #85B7EB;
    border: 1px solid rgba(133, 183, 235, 0.3);
  }

  .action-btn.edit svg { stroke: #85B7EB; fill: none; stroke-width: 2; }
  .action-btn.delete svg { stroke: #F5A0A0; fill: none; stroke-width: 2; }
</style>
@endpush

@section('content')

<div style="display:flex; align-items:center; justify-content:space-between;">
  <h1 class="page-title">Users</h1>
  <button type="button" class="btn-add-parts" data-modal="modalCreateUser">
    + Add User
  </button>
</div>

{{-- Stat cards --}}
<div class="stat-cards-row">
  <div class="stat-card">
    <div class="stat-card-label">Total Users</div>
    <div class="stat-card-value">{{ $stats['total'] ?? 6 }}</div>
    <div style="font-family: 'Space Grotesk', sans-serif; font-size: 9px; color: rgba(200,196,231,0.5); margin-top: 4px;">All accounts</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Admins</div>
    <div class="stat-card-value" style="color: #9CD465;">{{ $stats['admins'] ?? 2 }}</div>
    <div style="font-family: 'Space Grotesk', sans-serif; font-size: 9px; color: rgba(200,196,231,0.5); margin-top: 4px;">Full access</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-label">Staff</div>
    <div class="stat-card-value" style="color: #85B7EB;">{{ $stats['staff'] ?? 4 }}</div>
    <div style="font-family: 'Space Grotesk', sans-serif; font-size: 9px; color: rgba(200,196,231,0.5); margin-top: 4px;">Limited access</div>
  </div>
</div>

{{-- Table card --}}
<div class="table-card">
  <table class="users-table">
    <thead>
      <tr>
        <th></th>
        <th>Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $user)
      @php
        $initials = strtoupper(substr($user->first_name, 0, 1)) . strtoupper(substr($user->last_name, 0, 1));
        $roleClass = $user->role === 'admin' ? 'role-admin' : 'role-staff';
      @endphp
      <tr>
        <td>
          <div class="user-avatar">{{ $initials }}</div>
        </td>
        <td style="color: #C8C4E7; font-weight: 600;">{{ $user->first_name }} {{ $user->last_name }}</td>
        <td style="color: rgba(200,196,231,0.7);">{{ $user->username }}</td>
        <td style="color: rgba(200,196,231,0.7);">{{ $user->email }}</td>
        <td>
          <span class="role-badge {{ $roleClass }}">{{ ucfirst($user->role) }}</span>
        </td>
        <td>
          @if($user->status === 'active')
          <span style="color: #9CD465; font-weight: 600;">Active</span>
          @else
          <span style="color: rgba(200,196,231,0.5); font-weight: 600;">Inactive</span>
          @endif
        </td>
        <td>
          <div class="actions-cell">
            <button type="button" class="action-btn edit" title="Edit"
                    data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
              <svg width="15" height="15" viewBox="0 0 24 24">
                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
              </svg>
            </button>
            <button type="button" class="action-btn delete" title="Delete"
                    data-delete-url="{{ route('users.destroy', $user->id) }}"
                    data-item-name="{{ $user->first_name }} {{ $user->last_name }}">
              <svg width="15" height="15" viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                <line x1="10" y1="11" x2="10" y2="17"/>
                <line x1="14" y1="11" x2="14" y2="17"/>
              </svg>
            </button>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="8" class="table-empty">No users found.</td>
      </tr>
      @endforelse
    </tbody>
  </table>

  @if($users->hasPages())
  <div class="pagination-bar">
    <div class="pagination-info">
      Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} results
    </div>
    <div class="pagination-pages">
      {{ $users->appends(request()->query())->links() }}
    </div>
  </div>
  @endif
</div>

{{-- Include modals --}}
@include('modals.user-edit')
@include('components.modals.create-modals')

@endsection
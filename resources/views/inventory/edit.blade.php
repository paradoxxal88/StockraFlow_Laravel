{{-- resources/views/modals/category-edit.blade.php --}}
{{-- Edit Category modal — triggered from categories list (admin only) --}}
{{-- Usage: @include('modals.category-edit') in inventory/categories.blade.php --}}

@foreach($categories as $category)
<div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: #27255D; border: 1.5px solid #6B5FBF; border-radius: 14px;">
      <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.12);">
        <h5 class="modal-title" style="font-family: 'Audiowide', sans-serif; font-size: .95rem; margin: 0;">
          Edit {{ $category->name }}
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" action="{{ route('categories.update', $category->id) }}">
        @csrf
        @method('PATCH')

        <div class="modal-body" style="padding: 20px;">

          {{-- Category Name --}}
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 8px;">
              Category Name <span style="color: #F5A0A0;">*</span>
            </label>
            <input type="text" name="name" value="{{ $category->name }}" required
                   style="width: 100%; background: rgba(255,255,255,0.08); border: 1.5px solid rgba(200,196,231,0.3); border-radius: 6px; padding: 10px 12px; color: #fff; font-family: 'Space Grotesk', sans-serif; font-size: 11px; box-sizing: border-box;" />
          </div>

          {{-- Description --}}
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 8px;">
              Description
            </label>
            <textarea name="description"
                      style="width: 100%; background: rgba(255,255,255,0.08); border: 1.5px solid rgba(200,196,231,0.3); border-radius: 6px; padding: 10px 12px; color: #fff; font-family: 'Space Grotesk', sans-serif; font-size: 11px; resize: vertical; min-height: 60px; box-sizing: border-box;">{{ $category->description }}</textarea>
          </div>

          {{-- Icon Picker --}}
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 8px;">
              Icon
            </label>
            <div style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 8px;">
              @php
                $icons = ['box', 'cpu', 'hard-drive', 'wifi', 'zap', 'server'];
              @endphp
              @foreach($icons as $icon)
              <label style="display: flex; align-items: center; justify-content: center; padding: 12px; background: rgba(255,255,255,0.06); border: 1.5px solid rgba(200,196,231,0.3); border-radius: 6px; cursor: pointer; transition: all 0.12s;">
                <input type="radio" name="icon" value="{{ $icon }}" 
                       {{ $category->icon === $icon ? 'checked' : '' }}
                       style="display: none;" />
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #C8C4E7;">
                  @if($icon === 'box')
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                  @elseif($icon === 'cpu')
                    <rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/>
                  @elseif($icon === 'hard-drive')
                    <line x1="22" y1="12" x2="2" y2="12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.07 4H7.93a2 2 0 0 0-1.48.63z"/><circle cx="6" cy="19" r="1"/><circle cx="18" cy="19" r="1"/>
                  @elseif($icon === 'wifi')
                    <path d="M22.7 13.1l-7.1-7.1a1 1 0 0 0-1.4 0l-7.1 7.1M8.8 8.8l-6 6M22 21l-6-6M18 21l-6-6"/>
                  @elseif($icon === 'zap')
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                  @elseif($icon === 'server')
                    <rect x="2" y="2" width="20" height="8"/><rect x="2" y="14" width="20" height="8"/><line x1="6" y1="6" x2="6" y2="6"/><line x1="6" y1="18" x2="6" y2="18"/>
                  @endif
                </svg>
              </label>
              @endforeach
            </div>
          </div>

          {{-- Status --}}
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #C8C4E7; margin-bottom: 8px;">
              Status
            </label>
            <div style="display: flex; gap: 8px;">
              <label style="display: flex; align-items: center; padding: 8px 16px; background: {{ $category->status === 'active' ? 'rgba(156,212,101,0.2)' : 'rgba(255,255,255,0.06)' }}; border: 1.5px solid {{ $category->status === 'active' ? 'rgba(156,212,101,0.5)' : 'rgba(200,196,231,0.3)' }}; border-radius: 6px; cursor: pointer; transition: all 0.12s;">
                <input type="radio" name="status" value="active" 
                       {{ $category->status === 'active' ? 'checked' : '' }}
                       style="display: none;" />
                <span style="font-family: 'Space Grotesk', sans-serif; font-size: 10px; font-weight: 600; color: {{ $category->status === 'active' ? '#9CD465' : 'rgba(200,196,231,0.6)' }}; text-transform: uppercase;">
                  Active
                </span>
              </label>
              <label style="display: flex; align-items: center; padding: 8px 16px; background: {{ $category->status === 'inactive' ? 'rgba(200,196,231,0.1)' : 'rgba(255,255,255,0.06)' }}; border: 1.5px solid {{ $category->status === 'inactive' ? 'rgba(200,196,231,0.5)' : 'rgba(200,196,231,0.3)' }}; border-radius: 6px; cursor: pointer; transition: all 0.12s;">
                <input type="radio" name="status" value="inactive" 
                       {{ $category->status === 'inactive' ? 'checked' : '' }}
                       style="display: none;" />
                <span style="font-family: 'Space Grotesk', sans-serif; font-size: 10px; font-weight: 600; color: {{ $category->status === 'inactive' ? '#C8C4E7' : 'rgba(200,196,231,0.6)' }}; text-transform: uppercase;">
                  Inactive
                </span>
              </label>
            </div>
          </div>

          {{-- Divider --}}
          <div style="border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 0;"></div>

          {{-- Danger Zone --}}
          <div>
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #F5A0A0; margin-bottom: 12px;">
              Danger Zone
            </div>
            <form method="POST" action="{{ route('categories.destroy', $category->id) }}" style="display: inline;" 
                  onsubmit="return confirm('Delete {{ addslashes($category->name) }}? This cannot be undone.');">
              @csrf
              @method('DELETE')
              <button type="submit"
                      style="background: rgba(134,22,22,0.3); border: 1px solid rgba(134,22,22,0.6); color: #F5A0A0; padding: 8px 16px; border-radius: 6px; font-family: 'Space Grotesk', sans-serif; font-size: .75rem; font-weight: 600; text-transform: uppercase; cursor: pointer; transition: all 0.12s;">
                Delete Category
              </button>
            </form>
          </div>

        </div>

        <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,0.12); padding: 16px 20px; display: flex; gap: 12px; justify-content: flex-end;">
          <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal"
                  style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 600; cursor: pointer;">
            Cancel
          </button>
          <button type="submit" class="btn-modal-save"
                  style="background: #443D99; border: none; border-radius: 6px; color: #fff; padding: 8px 16px; font-family: 'Space Grotesk', sans-serif; font-size: .78rem; font-weight: 700; cursor: pointer; text-transform: uppercase; letter-spacing: 0.05em;">
            Save Changes
          </button>
        </div>

      </form>
    </div>
  </div>
</div>
@endforeach
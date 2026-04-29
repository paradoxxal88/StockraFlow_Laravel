@extends('layouts.app')
@section('title', 'Edit Category')

@section('content')
<div class="category-edit-page">

<div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
    <a href="{{ route('categories.index') }}"
       style="font-family:'Space Grotesk',sans-serif;font-size:.78rem;color:rgba(200,196,231,0.6);text-decoration:none;">
        ← Categories
    </a>
</div>
<h1 class="page-title" style="margin-bottom:24px;">Edit Category</h1>

<div class="edit-card">
    <form method="POST" action="{{ route('categories.update', $category->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Category Name</label>
            <input type="text" name="name"
                   class="form-input {{ $errors->has('name') ? 'form-input-error' : '' }}"
                   value="{{ old('name', $category->name) }}"
                   required>
            @error('name')
                <div class="form-error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-textarea {{ $errors->has('description') ? 'form-input-error' : '' }}">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <div class="form-error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select {{ $errors->has('status') ? 'form-input-error' : '' }}">
                <option value="active"   {{ old('status', $category->status) === 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $category->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')
                <div class="form-error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div style="display:flex;gap:12px;margin-top:8px;">
            <button type="submit" class="btn-save">Save Changes</button>
            <a href="{{ route('categories.index') }}" class="btn-cancel">Cancel</a>
        </div>
    </form>
</div>

</div>
@endsection

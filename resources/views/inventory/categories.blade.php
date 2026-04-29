@extends('layouts.app')

@section('title', 'Categories')

@section('content')

{{-- Page title row --}}
<div class="page-title-row" style="justify-content:space-between;">
  <h1 class="page-title">Categories</h1>
  @if(auth()->user()->role === 'admin')
    <button type="button" class="btn-add-cat" data-modal="modalCreateCategory">+ Add Category</button>
  @endif
</div>

{{-- Categories grid --}}
<div class="categories-grid">

  @forelse($categories as $category)
  <div class="cat-card">
    <div class="cat-icon-wrap" style="display:flex;align-items:center;justify-content:center;height:120px;">
      @php
        $iconLower = strtolower($category->icon);
        $imgMap = [
          'cpu' => 'CPU.jpg',
          'gpu' => 'GPU.jpg',
          'motherboard' => 'motherboard.jpg'
        ];
        $imgFile = $imgMap[$iconLower] ?? ($category->icon . '.jpg');
      @endphp
      <img src="{{ asset('images/categories/' . $imgFile) }}"
        alt="{{ $category->name }}"
        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
        style="width:100%; height:100%; object-fit:contain; padding:8px;">
      <i data-feather="{{ $category->icon }}" style="display:none; width:48px; height:48px; stroke:rgba(200,196,231,0.5);"></i>
    </div>
    <div class="cat-name">{{ $category->name }}</div>
    <div class="cat-count">{{ $category->products_count }} products</div>
    <div class="cat-desc">{{ $category->description }}</div>

    @if(auth()->user()->role === 'admin')
    <div class="cat-btn-row">
      <button type="button" class="btn-cat-delete"
              data-delete-url="{{ route('categories.destroy', $category->id) }}"
              data-item-name="{{ $category->name }}">Delete</button>
      <a href="{{ route('categories.edit', $category->id) }}" class="btn-cat-edit">Edit</a>
    </div>
    @endif
  </div>

  @empty
  <div class="cat-grid-empty">No categories found.</div>
  @endforelse

</div>

@include('components.modals.create-modals')

@endsection

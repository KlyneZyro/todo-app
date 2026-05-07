@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')

<div class="page-header">
    <h1 class="page-title">✏️ Edit Category</h1>
    <a href="{{ route('categories.index') }}" class="btn btn-ghost">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="card animate-in" style="max-width: 500px;">
    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Category Name *</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $category->name) }}" required>
            @error('name')
                <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Color *</label>
            <div style="display: flex; gap: 12px; align-items: center;">
                <input type="color" name="color" value="{{ old('color', $category->color) }}"
                       style="width: 50px; height: 40px; border-radius: 8px; border: 1px solid var(--border); cursor: pointer; background: transparent; padding: 2px;">
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    @foreach(['#6366f1','#f59e0b','#10b981','#ef4444','#3b82f6','#8b5cf6','#ec4899','#14b8a6'] as $preset)
                        <button type="button"
                                style="width: 28px; height: 28px; border-radius: 8px; background: {{ $preset }}; border: none; cursor: pointer;"
                                onclick="document.querySelector('[name=color]').value = '{{ $preset }}';">
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 8px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Changes
            </button>
            <a href="{{ route('categories.index') }}" class="btn btn-ghost">Cancel</a>
        </div>

    </form>  {{-- Category edit form ends HERE --}}

    {{-- Delete form safely outside --}}
    <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border);">
        <form method="POST" action="{{ route('categories.destroy', $category) }}"
              onsubmit="return confirm('Delete this category?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete Category
            </button>
        </form>
    </div>

</div>  {{-- .card ends here --}}

@endsection

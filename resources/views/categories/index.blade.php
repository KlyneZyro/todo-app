@extends('layouts.app')

@section('title', 'Manage Lists')

@section('content')

<div class="page-header">
    <h1 class="page-title">🏷️ Manage Lists</h1>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New List
    </a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px;">
    @forelse($categories as $category)
        <div class="card animate-in" style="border-top: 3px solid {{ $category->color }};">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                        {{-- Color swatch --}}
                        <span style="width: 14px; height: 14px; border-radius: 4px; background: {{ $category->color }}; display: inline-block;"></span>
                        <h3 style="font-size: 16px; font-weight: 700;">{{ $category->name }}</h3>
                    </div>
                    {{-- task_count comes from withCount('tasks') in the controller --}}
                    <p style="color: var(--text-muted); font-size: 13px;">
                        {{ $category->tasks_count }} task(s)
                    </p>
                </div>
                <div style="display: flex; gap: 6px;">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-ghost btn-sm">
                        <i class="fas fa-pen"></i>
                    </a>
                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                          onsubmit="return confirm('Delete this category? Tasks will not be deleted.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column: 1 / -1;">
            <div class="empty-state">
                <div class="empty-state-icon">🏷️</div>
                <div class="empty-state-title">No categories yet</div>
                <a href="{{ route('categories.create') }}" class="btn btn-primary" style="margin-top: 16px;">
                    <i class="fas fa-plus"></i> Create Category
                </a>
            </div>
        </div>
    @endforelse
</div>

@endsection

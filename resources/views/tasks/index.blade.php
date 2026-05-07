@extends('layouts.app')

@section('title', 'Tasks')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">
            {{-- Show different title based on status filter --}}
            @if($status === 'todo')         📋 To Do
            @elseif($status === 'in_progress') ⚡ In Progress
            @elseif($status === 'completed')   ✅ Completed
            @elseif($status === 'submitted')   📤 Submitted
            @else                              🗂 All Tasks
            @endif
        </h1>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">
            {{ $tasks->total() }} task(s) found
        </p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Task
    </a>
</div>

{{-- FILTER TABS --}}
<div class="filter-tabs">
    <a href="{{ route('tasks.index') }}"
       class="filter-tab {{ !$status ? 'active' : '' }}">All</a>
    <a href="{{ route('tasks.index', ['status' => 'todo']) }}"
       class="filter-tab {{ $status === 'todo' ? 'active' : '' }}">📋 To Do</a>
    <a href="{{ route('tasks.index', ['status' => 'in_progress']) }}"
       class="filter-tab {{ $status === 'in_progress' ? 'active' : '' }}">⚡ In Progress</a>
    <a href="{{ route('tasks.index', ['status' => 'completed']) }}"
       class="filter-tab {{ $status === 'completed' ? 'active' : '' }}">✅ Completed</a>
    <a href="{{ route('tasks.index', ['status' => 'submitted']) }}"
       class="filter-tab {{ $status === 'submitted' ? 'active' : '' }}">📤 Submitted</a>
</div>

{{-- SEARCH BAR --}}
<form method="GET" action="{{ route('tasks.index') }}"
      style="display: flex; gap: 10px; margin-bottom: 20px;">
    @if($status)
        {{-- Keep the status filter when searching --}}
        <input type="hidden" name="status" value="{{ $status }}">
    @endif
    <input type="text" name="search" class="form-control"
           placeholder="Search tasks..." value="{{ request('search') }}"
           style="max-width: 300px;">
    <button type="submit" class="btn btn-ghost">
        <i class="fas fa-search"></i> Search
    </button>
</form>

{{-- TASK LIST --}}
<div class="card">
    @forelse($tasks as $index => $task)
        <div class="task-card animate-in"
             style="
                --priority-color: {{ $task->priority === 'high' ? '#ef4444' : ($task->priority === 'medium' ? '#f59e0b' : '#10b981') }};
                animation-delay: {{ $index * 0.05 }}s;
             ">
            <div style="flex: 1; min-width: 0;">
                {{-- Task Title & Badges --}}
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px; flex-wrap: wrap;">
                    <span style="font-weight: 600; font-size: 15px; {{ in_array($task->status, ['completed','submitted']) ? 'text-decoration: line-through; opacity: 0.6;' : '' }}">
                        {{ $task->title }}
                    </span>

                    @php
                        $statusClass = match($task->status) {
                            'todo'        => 'badge-todo',
                            'in_progress' => 'badge-progress',
                            'completed'   => 'badge-completed',
                            'submitted'   => 'badge-submitted',
                        };
                        $statusLabel = match($task->status) {
                            'todo'        => 'To Do',
                            'in_progress' => 'In Progress',
                            'completed'   => 'Completed',
                            'submitted'   => 'Submitted',
                        };
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                    <span class="badge badge-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span>

                    @if($task->isOverdue())
                        <span class="badge badge-overdue"><i class="fas fa-triangle-exclamation"></i> Overdue</span>
                    @endif
                </div>

                {{-- Task Description --}}
                @if($task->description)
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 8px;">
                        {{ Str::limit($task->description, 100) }}
                        {{-- Str::limit() cuts the text at 100 characters --}}
                    </p>
                @endif

                {{-- Meta info: category + due date --}}
                <div style="display: flex; gap: 16px; font-size: 12px; color: var(--text-muted); flex-wrap: wrap;">
                    @if($task->category)
                        <span>
                            <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: {{ $task->category->color }}; margin-right: 4px;"></span>
                            {{ $task->category->name }}
                        </span>
                    @endif
                    @if($task->due_date)
                        <span style="{{ $task->isOverdue() ? 'color: #f87171;' : '' }}">
                            <i class="fas fa-calendar"></i>
                            {{ $task->due_date->format('M j, Y') }}
                        </span>
                    @endif
                    <span><i class="fas fa-clock"></i> {{ $task->created_at->diffForHumans() }}</span>
                </div>
            </div>

            {{-- QUICK STATUS UPDATE DROPDOWN --}}
            <form method="POST" action="{{ route('tasks.updateStatus', $task) }}"
                  style="display: flex; align-items: center;">
                @csrf   {{-- CSRF token for security (Section 5 lesson!) --}}
                @method('PATCH')   {{-- Override method to PATCH --}}
                <select name="status" onchange="this.form.submit()"
                        class="form-control" style="width: 140px; padding: 6px 10px; font-size: 12px;">
                    <option value="todo"        {{ $task->status === 'todo' ? 'selected' : '' }}>📋 To Do</option>
                    <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>⚡ In Progress</option>
                    <option value="completed"   {{ $task->status === 'completed' ? 'selected' : '' }}>✅ Completed</option>
                    <option value="submitted"   {{ $task->status === 'submitted' ? 'selected' : '' }}>📤 Submitted</option>
                </select>
            </form>

            {{-- Edit & Delete Buttons --}}
            <div style="display: flex; gap: 6px; align-items: center;">
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-ghost btn-sm">
                    <i class="fas fa-pen"></i>
                </a>

                {{-- Delete form (uses POST with DELETE method override) --}}
                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                      onsubmit="return confirm('Delete this task?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">🎉</div>
            <div class="empty-state-title">No tasks here!</div>
            <p style="font-size: 13px;">
                @if($status) No {{ $status }} tasks found. @else Add a task to get started! @endif
            </p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary" style="margin-top: 16px;">
                <i class="fas fa-plus"></i> Create Task
            </a>
        </div>
    @endforelse
</div>

{{-- PAGINATION LINKS --}}
{{-- Laravel auto-generates previous/next page buttons --}}
@if($tasks->hasPages())
    <div style="margin-top: 20px; display: flex; justify-content: center; gap: 8px;">
        {{ $tasks->appends(request()->query())->links() }}
    </div>
@endif

@endsection

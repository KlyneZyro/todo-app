{{-- @extends tells Blade to use the layout we just made --}}
@extends('layouts.app')

@section('title', 'Dashboard')

{{-- @section('content') fills the @yield('content') in the layout --}}
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">
            {{ now()->format('l, F j, Y') }}  {{-- Current date --}}
        </p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Task
    </a>
</div>

{{-- STAT CARDS GRID --}}
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px;">

    {{-- Total Tasks --}}
    <div class="stat-card animate-in stagger-1" style="--accent-color: var(--accent-light);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-label">Total Tasks</div>
                <div class="stat-number" style="color: var(--accent-light);">{{ $stats['total'] }}</div>
            </div>
            <div style="width: 44px; height: 44px; background: rgba(168,85,247,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                📋
            </div>
        </div>
    </div>

    {{-- To Do --}}
    <div class="stat-card animate-in stagger-2" style="--accent-color: #3b82f6;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-label">To Do</div>
                <div class="stat-number" style="color: #60a5fa;">{{ $stats['todo'] }}</div>
            </div>
            <div style="width: 44px; height: 44px; background: rgba(59,130,246,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                🔵
            </div>
        </div>
    </div>

    {{-- In Progress --}}
    <div class="stat-card animate-in stagger-3" style="--accent-color: #f59e0b;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-label">In Progress</div>
                <div class="stat-number" style="color: #fbbf24;">{{ $stats['in_progress'] }}</div>
            </div>
            <div style="width: 44px; height: 44px; background: rgba(245,158,11,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                🟡
            </div>
        </div>
    </div>

    {{-- Completed --}}
    <div class="stat-card animate-in stagger-4" style="--accent-color: #10b981;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-label">Completed</div>
                <div class="stat-number" style="color: #34d399;">{{ $stats['completed'] }}</div>
            </div>
            <div style="width: 44px; height: 44px; background: rgba(16,185,129,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                ✅
            </div>
        </div>
    </div>

    {{-- Submitted --}}
    <div class="stat-card animate-in stagger-5" style="--accent-color: #8b5cf6;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-label">Submitted</div>
                <div class="stat-number" style="color: #a78bfa;">{{ $stats['submitted'] }}</div>
            </div>
            <div style="width: 44px; height: 44px; background: rgba(139,92,246,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                📤
            </div>
        </div>
    </div>

    {{-- Overdue --}}
    <div class="stat-card animate-in stagger-5" style="--accent-color: #ef4444;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-label">Overdue</div>
                <div class="stat-number" style="color: #f87171;">{{ $stats['overdue'] }}</div>
            </div>
            <div style="width: 44px; height: 44px; background: rgba(239,68,68,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                ⚠️
            </div>
        </div>
    </div>
</div>

{{-- RECENT TASKS --}}
<div class="card animate-in" style="animation-delay: 0.3s;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="font-size: 18px; font-weight: 700;">Recent Tasks</h2>
        <a href="{{ route('tasks.index') }}" style="color: var(--accent-light); font-size: 13px; text-decoration: none;">
            View all <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    @forelse($recentTasks as $task)
        {{-- @forelse = foreach but with an @empty fallback --}}
        <div class="task-card"
             style="--priority-color: {{ $task->priority === 'high' ? '#ef4444' : ($task->priority === 'medium' ? '#f59e0b' : '#10b981') }};">
            <div style="flex: 1; min-width: 0;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px; flex-wrap: wrap;">
                    <span style="font-weight: 600; font-size: 15px;">{{ $task->title }}</span>

                    {{-- Status badge --}}
                    @php
                        // PHP inside blade templates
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

                    {{-- Priority badge --}}
                    <span class="badge badge-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span>

                    {{-- Overdue warning --}}
                    @if($task->isOverdue())
                        <span class="badge badge-overdue"><i class="fas fa-clock"></i> Overdue</span>
                    @endif
                </div>

                <div style="display: flex; gap: 16px; font-size: 12px; color: var(--text-muted);">
                    @if($task->category)
                        <span>
                            {{-- Color dot from category --}}
                            <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: {{ $task->category->color }}; margin-right: 4px;"></span>
                            {{ $task->category->name }}
                        </span>
                    @endif
                    @if($task->due_date)
                        <span><i class="fas fa-calendar"></i> {{ $task->due_date->format('M j, Y') }}</span>
                    @endif
                </div>
            </div>

            {{-- Action buttons --}}
            <div style="display: flex; gap: 8px; align-items: center;">
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-ghost btn-sm">
                    <i class="fas fa-pen"></i>
                </a>
            </div>
        </div>
    @empty
        {{-- This shows if $recentTasks is empty --}}
        <div class="empty-state">
            <div class="empty-state-icon">📝</div>
            <div class="empty-state-title">No tasks yet</div>
            <p style="font-size: 13px;">Create your first task to get started!</p>
        </div>
    @endforelse
</div>

@endsection

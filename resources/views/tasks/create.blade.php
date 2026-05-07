@extends('layouts.app')

@section('title', 'Create Task')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">➕ Create New Task</h1>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">Fill in the details below</p>
    </div>
    <a href="{{ route('tasks.index') }}" class="btn btn-ghost">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="card animate-in" style="max-width: 700px;">
    {{-- The form action points to the store() method --}}
    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf  {{-- Always include this in forms! Prevents CSRF attacks --}}

        {{-- TITLE --}}
        <div class="form-group">
            <label class="form-label">Task Title *</label>
            {{-- old('title') repopulates the field if validation fails --}}
            <input type="text" name="title" class="form-control"
                   placeholder="What needs to be done?"
                   value="{{ old('title') }}" required>
            @error('title')
                {{-- @error shows validation error messages --}}
                <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- DESCRIPTION --}}
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"
                      placeholder="Add more details (optional)...">{{ old('description') }}</textarea>
            @error('description')
                <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        {{-- STATUS & PRIORITY (side by side) --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="status" class="form-control">
                    <option value="todo"        {{ old('status') === 'todo' ? 'selected' : '' }}>📋 To Do</option>
                    <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>⚡ In Progress</option>
                    <option value="completed"   {{ old('status') === 'completed' ? 'selected' : '' }}>✅ Completed</option>
                    <option value="submitted"   {{ old('status') === 'submitted' ? 'selected' : '' }}>📤 Submitted</option>
                </select>
                @error('status')
                    <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Priority *</label>
                <select name="priority" class="form-control">
                    <option value="low"    {{ old('priority') === 'low' ? 'selected' : '' }}>🟢 Low</option>
                    <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                    <option value="high"   {{ old('priority') === 'high' ? 'selected' : '' }}>🔴 High</option>
                </select>
                @error('priority')
                    <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- CATEGORY & DUE DATE --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control">
                    <option value="">— No Category —</option>
                    @foreach($categories as $category)
                        {{-- Loop through all categories for the dropdown --}}
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Due Date</label>
                <input type="date" name="due_date" class="form-control"
                       value="{{ old('due_date') }}">
                @error('due_date')
                    <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- SUBMIT BUTTON --}}
        <div style="display: flex; gap: 10px; margin-top: 8px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create Task
            </button>
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

@endsection

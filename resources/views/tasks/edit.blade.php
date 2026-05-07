@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">✏️ Edit Task</h1>
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">{{ $task->title }}</p>
    </div>
    <a href="{{ route('tasks.index') }}" class="btn btn-ghost">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="card animate-in" style="max-width: 700px;">
    {{-- PUT method because we're updating a resource --}}
    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')   {{-- HTML forms only support GET/POST, so we fake PUT --}}

        <div class="form-group">
            <label class="form-label">Task Title *</label>
            {{-- old() checks for re-populated value first, then falls back to $task->title --}}
            <input type="text" name="title" class="form-control"
                   value="{{ old('title', $task->title) }}" required>
            @error('title')
                <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $task->description) }}</textarea>
            @error('description')
                <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="status" class="form-control">
                    <option value="todo"        {{ old('status', $task->status) === 'todo' ? 'selected' : '' }}>📋 To Do</option>
                    <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>⚡ In Progress</option>
                    <option value="completed"   {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>✅ Completed</option>
                    <option value="submitted"   {{ old('status', $task->status) === 'submitted' ? 'selected' : '' }}>📤 Submitted</option>
                </select>
                @error('status')
                    <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Priority *</label>
                <select name="priority" class="form-control">
                    <option value="low"    {{ old('priority', $task->priority) === 'low' ? 'selected' : '' }}>🟢 Low</option>
                    <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                    <option value="high"   {{ old('priority', $task->priority) === 'high' ? 'selected' : '' }}>🔴 High</option>
                </select>
                @error('priority')
                    <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control">
                    <option value="">— No Category —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $task->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Due Date</label>
                {{-- format('Y-m-d') formats date for the HTML date input --}}
                <input type="date" name="due_date" class="form-control"
                       value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
            </div>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 8px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Changes
            </button>
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Cancel</a>
        </div>

    </form>  {{-- Edit form ends HERE --}}

    {{-- Delete form is NOW outside the edit form --}}
    <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border);">
        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
              onsubmit="return confirm('Are you sure you want to delete this task?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete Task
            </button>
        </form>
    </div>

</div>  {{-- .card ends here --}}

@endsection

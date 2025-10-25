@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="container">
    <div class="form-container">
        <h2>Edit Tugas</h2>
        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">Judul Tugas</label>
                <input type="text" name="title" id="title" class="form-input" value="{{ old('title', $task->title) }}" required>
                @error('title')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="description">Deskripsi (Opsional)</label>
                <textarea name="description" id="description" rows="4" class="form-textarea">{{ old('description', $task->description) }}</textarea>
            </div>
            <div class="form-group">
                <label for="deadline">Deadline</label>
                <input type="datetime-local" name="deadline" id="deadline" class="form-input" value="{{ old('deadline', \Carbon\Carbon::parse($task->deadline)->format('Y-m-d\TH:i')) }}" required>
                @error('deadline')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="status">Status Tugas</label>
                <select name="status" id="status" class="form-select">
                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="form-actions">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update Tugas</button>
            </div>
        </form>
    </div>
</div>
@endsection
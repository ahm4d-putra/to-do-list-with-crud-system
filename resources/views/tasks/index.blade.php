@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')


    <div class="page-header">
        <h2>Daftar Tugas Saya</h2>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Tugas Baru</a>
    </div>

    <div class="task-grid">
        @forelse($tasks as $task)
            <div class="task-card">
                <div class="task-card-header">
                    <h3 class="{{ $task->status == 'completed' ? 'completed' : '' }}">{{ $task->title }}</h3>
                    <span class="task-status {{ $task->status == 'completed' ? 'status-completed' : 'status-pending' }}">
                        {{ $task->status == 'completed' ? 'Selesai' : 'Pending' }}
                    </span>
                </div>
                @if($task->description)
                    <p class="task-description">{{ Str::limit($task->description, 100) }}</p>
                @endif
                <div class="task-deadline">
                    Deadline: {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y, H:i') }}
                    @if($task->deadline->isPast())
                        <span class="danger">⚠️ Terlewat</span>
                    @elseif($task->deadline->diffInHours(now()) < 24 && $task->status != 'completed')
                        <span class="warning">⏰ Kurang dari 24 jam</span>
                    @endif
                </div>
                <div class="task-card-footer">
                    <a href="{{ route('tasks.edit', $task->id) }}" class="edit-link">Edit</a>
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus tugas ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <h3>Belum ada tugas</h3>
                <p>Mulai dengan menambahkan tugas baru.</p>
                <div style="margin-top: 24px;">
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Tambah Tugas Pertama</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
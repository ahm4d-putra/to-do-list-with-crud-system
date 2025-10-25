@extends('layouts.app')

@section('title', 'Tambah Tugas Baru')

@section('content')
<div class="container">
    <div class="form-container">
        <h2>Buat Tugas Baru</h2>
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="title">Judul Tugas</label>
                <input type="text" name="title" id="title" class="form-input" placeholder="Masukkan judul tugas..." value="{{ old('title') }}" required>
                @error('title')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group">
                <label for="description">Deskripsi (Opsional)</label>
                <textarea name="description" id="description" rows="4" class="form-textarea" placeholder="Tambahkan deskripsi...">{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label for="deadline">Deadline</label>
                <input type="datetime-local" name="deadline" id="deadline" class="form-input" value="{{ old('deadline') }}" required>
                @error('deadline')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-actions">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Tugas</button>
            </div>
        </form>
    </div>
</div>
@endsection
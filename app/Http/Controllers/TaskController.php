<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     * Hanya menampilkan tugas milik user yang login.
     */
    public function index()
    {
        $tasks = auth()->user()->tasks()->orderBy('deadline', 'asc')->get();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan tugas dan mengaitkannya dengan user yang login.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date|after_or_equal:now',
        ]);

        // Buat tugas baru dan hubungkan dengan user
        auth()->user()->tasks()->create($request->all());

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function show(Task $task)
    {
        return redirect()->route('tasks.index');
    }

    /**
     * Show the form for editing the specified resource.
     * Tambahkan pengecekan: apakah user ini pemilik tugas?
     */
    public function edit(Task $task)
    {
        if (auth()->user()->id !== $task->user_id) {
            abort(403); // Forbidden
        }
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     * Tambahkan pengecekan kepemilikan.
     */
    public function update(Request $request, Task $task)
    {
        if (auth()->user()->id !== $task->user_id) {
            abort(403); // Forbidden
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date|after_or_equal:now',
            'status' => 'required|in:pending,completed',
        ]);

        $task->update($request->all());

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * Tambahkan pengecekan kepemilikan.
     */
    public function destroy(Task $task)
    {
        if (auth()->user()->id !== $task->user_id) {
            abort(403); // Forbidden
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus!');
    }
}
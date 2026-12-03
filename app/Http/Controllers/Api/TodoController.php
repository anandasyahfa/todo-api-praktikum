<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use App\Models\Todo;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $todos =$request->user()->todos()->latest()->get();

        return response()->json([
            'message' => 'Daftar To-Do berhasil diambil',
            'data' => $todos,
        ]);
    }

    public function store(StoreTodoRequest $request)
    {
        $todo = $request->user()->todos()->create($request->validated());

        return response()->json([
            'message' => 'To-Do berhasil dibuat',
            'data' => $todo,
        ], 201);
    }

    public function show(Todo $todo)
    {
        $this->authorize('view',$todo);

        return response()->json([
            'message' => 'Detail To-Do berhasil diambil',
            'data' => $todo,
        ]);
    }

    public function update(UpdateTodoRequest $request, Todo$todo)
    {
        $this->authorize('update',$todo);

        $todo->update($request->validated());

        return response()->json([
            'message' => 'To-Do berhasil diperbarui',
            'data' => $todo,
        ]);
    }

    public function destroy(Todo $todo)
    {
        $this->authorize('delete',$todo);

        $todo->delete();

        return response()->json([
            'message' => 'To-Do berhasil dihapus',
        ]);
    }
}

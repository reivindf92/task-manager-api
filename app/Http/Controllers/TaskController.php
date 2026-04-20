<?php

namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return response()->json(auth()->user()->tasks);
    }
    public function store(Request $request)
{
    // Validación
    $request->validate([
        'title' => 'required|min:3'
    ]);

    // Crear tarea
    $task = Task::create([
        'title' => $request->title,
        'completed' => false,
        'user_id' => auth()->id()
    ]);

    // Respuesta
    return response()->json($task, 201);
} 
public function update(Request $request, $id)
{
    // Validación
    $request->validate([
        'title' => 'required|min:3'
    ]);

    // Buscar tarea
    $task = Task::findOrFail($id);

    // Actualizar
    $task->update([
        'title' => $request->title,
        'completed' => $request->completed ?? false
    ]);

    // Respuesta
    return response()->json($task, 200);
}
public function destroy($id)
{
    $task = Task::findOrFail($id);

    $task->delete();

    return response()->json([
        'message' => 'Tarea eliminada correctamente'
    ], 200);
}

}

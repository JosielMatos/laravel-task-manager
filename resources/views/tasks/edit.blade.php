@extends('layouts.app')

@section('title', 'Editar Tarefa | Gerenciador de Tarefas')

@section('content')
    <div class="max-w-2xl mx-auto py-10">
        <h1 class="text-2xl font-bold mb-6 text-gray-800 text-center">Editar Tarefa</h1>

        <form action="{{ route('tasks.update', $task) }}" method="POST" class="bg-white shadow-md rounded-lg p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-gray-700 font-medium mb-1">Título</label>
                <input type="text" name="title" id="title" value="{{ old('title', $task->title) }}" required
                    class="w-full border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="description" class="block text-gray-700 font-medium mb-1">Descrição</label>
                <textarea name="description" id="description" rows="3"
                        class="w-full border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description', $task->description) }}</textarea>
            </div>

            <div>
                <label for="due_date" class="block text-gray-700 font-medium mb-1">Prazo</label>
                <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '') }}"
                    class="w-full border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_completed" id="is_completed" value="1" {{ $task->is_completed ? 'checked' : '' }}
                    class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                <label for="is_completed" class="ml-2 text-gray-700">Marcar como concluída</label>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('tasks.index') }}" class="text-gray-600 hover:underline">Voltar</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                    Atualizar
                </button>
            </div>
        </form>
    </div>
@endsection

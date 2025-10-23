@extends('layouts.app')

@section('title', 'Minhas Tarefas | Gerenciador de Tarefas')

@section('content')
    <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Minhas Tarefas</h1>

        <div class="flex justify-end mb-4">
            <a href="{{ route('tasks.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                + Nova Tarefa
            </a>
        </div>

        @php
            $nextSort = $sort === 'asc' ? 'desc' : 'asc';
        @endphp

        <a href="{{ route('tasks.index', ['sort' => $nextSort]) }}"
        class="px-4 py-2 rounded-lg border bg-white text-gray-700 hover:bg-gray-100 shadow">
            Ordenar por Prazo
            @if ($sort === 'asc')
                ↑
            @else
                ↓
            @endif
        </a>

        @if ($tasks->isEmpty())
            <p class="text-center text-gray-600">Nenhuma tarefa cadastrada.</p>
        @else
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="py-3 px-4 text-left">Título</th>
                            <th class="py-3 px-4 text-left">Prazo</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3 px-4">{{ $task->title }}</td>
                                <td class="py-3 px-4">{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') : '-' }}</td>
                                <td class="py-3 px-4 text-center">
                                    @if ($task->is_completed)
                                        <span class="text-green-600 font-semibold">Concluída</span>
                                    @else
                                        <span class="text-yellow-600 font-semibold">Pendente</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right space-x-2">
                                    <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline">Editar</a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Tem certeza que deseja excluir?')" class="text-red-600 hover:underline">
                                            Excluir
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

  {{ $tasks->links() }}
@endsection

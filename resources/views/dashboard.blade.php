@extends('layouts.app') 

@section('title', 'Dashboard - Backlog') 

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800 font-mono">Dashboard</h1>
        <input type="text" placeholder="Search task..." class="border rounded-lg px-3 py-2 w-1/3 font-mono">
    </div>

    <div class="flex gap-3 mb-4">

        <select class="border rounded-lg px-3 py-2 font-mono">
            <option>All Status</option>
            <option>Todo</option>
            <option>In Progress</option>
            <option>Done</option>
        </select>
        <select class="border rounded-lg px-3 py-2 font-mono">
            <option>All Priority</option>
            <option>Low</option>
            <option>Medium</option>
            <option>High</option>
        </select>
        <a href="{{ route('tasks.create') }}"
              class="ml-auto bg-green-400 hover:bg-green-500 text-white font-semibold py-2 px-4 rounded-lg">
                + Add Task
          </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto font-mono">
        <table class="min-w-full table-auto border-collapse">
            <thead class="bg-gray-400 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-left">Priority</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Due Date</th>
                    <th class="px-4 py-2 text-left">Category</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2 font-medium text-gray-800">{{ $task->title }}</td>
                    <td class="px-4 py-2">{{ ucfirst($task->priority) }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-xs font-semibold rounded
                          @if($task->status == 'todo') bg-yellow-200 text-gray-700
                          @elseif($task->status == 'in_progress') bg-yellow-200 text-yellow-700
                          @else bg-green-200 text-green-700 @endif">
                          {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </td>
                    <td class="px-4 py-2">{{ $task->due_date ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $task->category->name ?? '-' }}</td>
                    <td class="px-4 py-2 text-center">
                        <a href="{{ route('tasks.edit', $task->id) }}"
                          class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold px-3 py-1 rounded-md mr-1">
                          Edit
                        </a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit"
                            onclick="return confirm('Delete this task?')"
                            class="inline-block bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-3 py-1 rounded-md">
                            Delete
                          </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                        No tasks found. Add your first task!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
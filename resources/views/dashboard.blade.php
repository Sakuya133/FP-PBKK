<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

<!-- ===== NAVBAR ===== -->
<nav class="relative bg-green-600">
  <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
    <div class="relative flex h-16 items-center justify-between">
      <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
        <div class="flex shrink-0 items-center">
          <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
            alt="Logo" class="h-8 w-auto" />
        </div>
        <div class="hidden sm:ml-6 sm:block">
          <div class="flex space-x-4">
            <a href="#" class="rounded-md bg-green-900 px-3 py-2 text-sm font-medium text-white">Dashboard</a>
            <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-50 hover:bg-white/5 hover:text-white">Team</a>
            <a href="#" class="rounded-md px-3 py-2 text-sm font-medium text-gray-50 hover:bg-white/5 hover:text-white">Projects</a>
          </div>
        </div>
      </div>

      <!-- Logout -->
      <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:ml-6 sm:pr-0">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit"
            class="text-white bg-green-700 hover:bg-green-800 font-medium rounded-lg text-sm px-4 py-2">
            Logout
          </button>
        </form>
      </div>
    </div>
  </div>
</nav>

<!-- ===== MAIN DASHBOARD ===== -->
<main class="max-w-7xl mx-auto p-6">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">📋 Project Backlog</h1>
    <a href="{{ route('tasks.create') }}"
       class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg">
       + Add Task
    </a>
  </div>

  <!-- Search and Filter -->
  <div class="flex gap-3 mb-4">
    <input type="text" placeholder="Search task..." class="border rounded-lg px-3 py-2 w-1/3">
    <select class="border rounded-lg px-3 py-2">
      <option>All Status</option>
      <option>Todo</option>
      <option>In Progress</option>
      <option>Done</option>
    </select>
    <select class="border rounded-lg px-3 py-2">
      <option>All Priority</option>
      <option>Low</option>
      <option>Medium</option>
      <option>High</option>
    </select>
  </div>

  <!-- ===== TASK TABLE ===== -->
  <div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full table-auto border-collapse">
      <thead class="bg-green-600 text-white">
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
              @if($task->status == 'todo') bg-gray-200 text-gray-700
              @elseif($task->status == 'in_progress') bg-yellow-200 text-yellow-700
              @else bg-green-200 text-green-700 @endif">
              {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
          </td>
          <td class="px-4 py-2">{{ $task->due_date ?? '-' }}</td>
          <td class="px-4 py-2">{{ $task->category->name ?? '-' }}</td>
          <td class="px-4 py-2 text-center">
            <!-- ===== TOMBOL EDIT & DELETE ===== -->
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
</main>

</body>
</html>

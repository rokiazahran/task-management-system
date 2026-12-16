
<x-app-layout>

<div class="py-10 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Title -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">My Tasks</h1>
                <p class="text-gray-500 mt-2">Manage and track all your tasks.</p>
            </div>

            <a href="{{ route('tasks.create') }}"
               class="bg-purple-600 text-white px-3 py-3 rounded-xl hover:bg-purple-700 transition">
                + Add New Task
            </a>
        </div>

       
<!-- Search and Filter -->
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">

<form action="{{ route('tasks.index') }}" method="GET"
      class="grid grid-cols-1 md:grid-cols-12 gap-4">

    <div class="md:col-span-6">
        <label class="block text-sm font-medium text-gray-700 mb-3">
            Search Tasks
        </label>

        <input type="text"
               name="search"
               placeholder="Enter task title..."
               value="{{ request('search') }}"
               class="w-full h-12 px-4 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-purple-500 focus:ring-2 focus:ring-purple-100 outline-none transition">
    </div>

    <div class="md:col-span-3">
        <label class="block text-sm font-medium text-gray-700 mb-">
            Filter by Status
        </label>

        <select name="status"
                class="w-full h-12 px-4 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-purple-500 focus:ring-2 focus:ring-purple-100 outline-none transition">
            <option value="">All Statuses</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
    </div>

    <div class="md:col-span-3 flex items-end gap-4">

    <button type="submit"
        style="height: 52px;"
        class="w-full bg-purple-600 text-white rounded-xl font-medium hover:bg-purple-700 transition">
    Search
</button>

<button type="submit"
        style="height: 52px; width: 160px;"
        class="bg-purple-600 text-white rounded-xl font-medium hover:bg-purple-700 transition">
    Submit
</button>

</div>

</form>
</div>


        <!-- Tasks Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-100">
    <tr>
        <th style="text-align: left; padding-left: 18px;"
            class="py-4 text-sm font-semibold text-gray-600">
            #
        </th>

        <th style="text-align: left; padding-left: 18px;"
            class="py-4 text-sm font-semibold text-gray-600">
            Title
        </th>

        <th style="text-align: left; padding-left: 18px;"
            class="py-4 text-sm font-semibold text-gray-600">
            Description
        </th>

        <th style="text-align: left; padding-left: 18px;"
            class="py-4 text-sm font-semibold text-gray-600">
            Status
        </th>

        <th style="text-align: left; padding-left: 18px;"
            class="py-4 text-sm font-semibold text-gray-600">
            Due Date
        </th>

        <th style="text-align: left; padding-left: 18px;"
            class="py-4 text-sm font-semibold text-gray-600">
            Actions
        </th>
    </tr>
</thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($tasks as $task)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4 text-gray-500">{{ $task->id }}</td>

                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $task->title }}
                                </td>

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $task->description ?: '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($task->status == 'pending')
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">
                                            Pending
                                        </span>
                                    @elseif($task->status == 'in_progress')
                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-medium">
                                            In Progress
                                        </span>
                                    @else
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">
                                            Completed
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $task->due_date ?? '—' }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('tasks.edit', $task->id) }}"
                                           class="bg-blue-50 text-blue-600 px-3 py-2 rounded-lg text-sm hover:bg-blue-100 transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('tasks.destroy', $task->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this task?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="bg-red-50 text-red-600 px-3 py-2 rounded-lg text-sm hover:bg-red-100 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-gray-500">
                                    No tasks found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

</x-app-layout>


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome Section -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    Welcome Back!
                </h1>
                <p class="text-gray-500 mt-2">
                    Here's an overview of your tasks.
                </p>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Total Tasks -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <h3 class="text-gray-500 font-medium">Total Tasks</h3>
                        <span class="bg-purple-100 text-purple-600 p-3 rounded-xl">
                            Total
                        </span>
                    </div>
                    <p class="text-4xl font-bold text-gray-800 mt-5">
                        {{ $totalTasks }}
                    </p>
                    <p class="text-sm text-gray-400 mt-2">All your tasks</p>
                </div>

                <!-- Pending -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <h3 class="text-gray-500 font-medium">Pending</h3>
                        <span class="bg-yellow-100 text-yellow-600 p-3 rounded-xl">
                            Pending
                        </span>
                    </div>
                    <p class="text-4xl font-bold text-yellow-500 mt-5">
                        {{ $pendingTasks }}
                    </p>
                    <p class="text-sm text-gray-400 mt-2">Tasks waiting to start</p>
                </div>

                <!-- In Progress -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <h3 class="text-gray-500 font-medium">In Progress</h3>
                        <span class="bg-blue-100 text-blue-600 p-3 rounded-xl">
                            Active
                        </span>
                    </div>
                    <p class="text-4xl font-bold text-blue-500 mt-5">
                        {{ $inProgressTasks }}
                    </p>
                    <p class="text-sm text-gray-400 mt-2">Currently working on</p>
                </div>

                <!-- Completed -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center">
                        <h3 class="text-gray-500 font-medium">Completed</h3>
                        <span class="bg-green-100 text-green-600 p-3 rounded-xl">
                            Done
                        </span>
                    </div>
                    <p class="text-4xl font-bold text-green-500 mt-5">
                        {{ $completedTasks }}
                    </p>
                    <p class="text-sm text-gray-400 mt-2">Successfully completed</p>
                </div>

            </div>

            <!-- Quick Actions -->
            <div class="mt-10 bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-xl font-bold text-gray-800">
                    Quick Actions
                </h3>

                <p class="text-gray-500 mt-2 mb-6">
                    Manage your tasks easily.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('tasks.index') }}"
                       class="bg-purple-600 text-white px-6 py-3 rounded-xl hover:bg-purple-700 transition">
                        View All Tasks
                    </a>

                    <a href="{{ route('tasks.create') }}"
                       class="bg-purple-50 text-purple-700 px-6 py-3 rounded-xl hover:bg-purple-100 transition">
                        + Add New Task
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

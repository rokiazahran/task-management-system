
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <h3 class="text-2xl font-bold text-gray-800 mb-6">
                Tasks Overview
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Total Tasks -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="text-gray-500">Total Tasks</h4>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ $totalTasks }}
                    </p>
                </div>

                <!-- Pending -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="text-gray-500">Pending</h4>
                    <p class="text-3xl font-bold text-yellow-500">
                        {{ $pendingTasks }}
                    </p>
                </div>

                <!-- In Progress -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="text-gray-500">In Progress</h4>
                    <p class="text-3xl font-bold text-blue-500">
                        {{ $inProgressTasks }}
                    </p>
                </div>

                <!-- Completed -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="text-gray-500">Completed</h4>
                    <p class="text-3xl font-bold text-green-500">
                        {{ $completedTasks }}
                    </p>
                </div>

            </div>

            <div class="mt-8">
                <a href="{{ route('tasks.index') }}"
                   class="bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700">
                    View All Tasks
                </a>
            </div>

        </div>
    </div>
</x-app-layout>

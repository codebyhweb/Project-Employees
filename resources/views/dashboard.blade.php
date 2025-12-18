<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900 text-xl font-bold">Active Projects</div>
                    <div class="text-4xl text-indigo-600 font-bold mt-2">{{ $activeProjectsCount }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900 text-xl font-bold">Total Employees (Active Projects)</div>
                    <div class="text-4xl text-green-600 font-bold mt-2">{{ $employeesCount }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Projects by Status</h3>
                    <ul>
                        @foreach($projectsByStatus as $status => $count)
                            <li class="flex justify-between items-center py-2 border-b last:border-0">
                                <span class="capitalize text-gray-700">{{ str_replace('_', ' ', $status) }}</span>
                                <span class="bg-gray-100 text-gray-800 py-1 px-3 rounded-full text-sm font-semibold">{{ $count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Recently Updated Projects</h3>
                    <ul>
                        @forelse($recentProjects as $project)
                            <li class="flex justify-between items-center py-2 border-b last:border-0">
                                <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                    {{ $project->name }}
                                </a>
                                <span class="text-xs text-gray-500">{{ $project->updated_at->diffForHumans() }}</span>
                            </li>
                        @empty
                            <p class="text-gray-500">No projects yet.</p>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

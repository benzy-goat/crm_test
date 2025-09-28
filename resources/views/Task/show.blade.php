<x-layouts>
    <main class="flex-1 overflow-auto">
        <div class="px-4 py-4">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-semibold text-white">{{$task->title}}</h2>

                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('tasks.edit', $task->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                        </svg>
                        Edit TASK
                    </a>
                    <a href="{{ route('tasks.index') }}" class="bg-gray-700 hover:bg-gray-600 text-gray-300 font-medium py-2 px-4 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Tasks
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Task Information Card -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-4 text-white">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold">Task Information</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="font-medium text-xs text-gray-400">Description</p>
                            <p class="text-sm text-gray-300">{{$task->description}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Deadline</p>
                            <p class="text-sm text-gray-300">{{$task->deadline}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Status</p>
                            <span class="bg-green-600 text-white text-xs font-semibold px-2 py-1 rounded-full">{{$task->status}}</span>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Created</p>
                            <p class="text-sm text-gray-300"> {{ $task->created_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Assigned User Card -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-4 text-white">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold">Assigned User</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="font-medium text-xs text-gray-400">Name</p>
                            <p class="text-sm text-gray-300">{{$task->user->name}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Email</p>
                            <p class="text-sm text-gray-300">{{$task->user->email}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Phone</p>
                            <p class="text-sm text-gray-300">{{$task->user->phone}}</p>
                        </div>
                    </div>
                </div>

                <!-- Project Information Card -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-4 text-white">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold">Project Information</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="font-medium text-xs text-gray-400">Project Title</p>
                            <p class="text-sm text-gray-300">{{$task->project->title}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Project Status</p>
                            <span class="bg-orange-600 text-white text-xs font-semibold px-2 py-1 rounded-full">{{$task->project->status}}</span>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</x-layouts>

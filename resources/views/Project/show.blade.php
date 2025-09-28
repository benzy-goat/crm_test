<x-layouts>
    <main class="flex-1 overflow-auto">
        <div class="px-4 py-4">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-semibold text-white">{{$project->title}}</h2>

                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('projects.edit', $project->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                        </svg>
                        Edit Project
                    </a>
                    <a href="{{ route('projects.index') }}" class="bg-gray-700 hover:bg-gray-600 text-gray-300 font-medium py-2 px-4 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Projects
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Project Information Card -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-4 text-white">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold">Project Information</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="font-medium text-xs text-gray-400">Description</p>
                            <p class="text-sm text-gray-300">{{$project->description}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Begin</p>
                            <p class="text-sm text-gray-300">{{$project->begin}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Deadline</p>
                            <p class="text-sm text-gray-300">{{$project->deadline}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Status</p>
                            <span class="bg-green-600 text-white text-xs font-semibold px-2 py-1 rounded-full">{{$project->status}}</span>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Created</p>
                            <p class="text-sm text-gray-300"> {{ $project->created_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Assigned User Card -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-4 text-white">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold">Assigned Developer</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="font-medium text-xs text-gray-400">Name</p>
                            <p class="text-sm text-gray-300">{{$project->user->name}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Email</p>
                            <p class="text-sm text-gray-300">{{$project->user->email}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Phone</p>
                            <p class="text-sm text-gray-300">{{$project->user->phone}}</p>
                        </div>
                    </div>
                </div>

                <!-- Client Information Card -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-4 text-white">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold">Client Information</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="font-medium text-xs text-gray-400">Company</p>
                            <p class="text-sm text-gray-300">{{$project->client->company_name}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Contact Person</p>
                            <p class="text-sm text-gray-300">{{$project->client->contact_name}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Email</p>
                            <p class="text-sm text-gray-300">{{$project->client->contact_email}}</p>
                        </div>
                        <div>
                            <p class="font-medium text-xs text-gray-400">Phone</p>
                            <p class="text-sm text-gray-300">{{$project->client->contact_phone}}</p>
                        </div>
                    </div>
                </div>

                <!-- Tasks Information Card -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center mb-4 text-white">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <h3 class="text-lg font-semibold">Tasks Information</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="font-medium text-xs text-gray-400">Total Tasks</p>
                            <p class="text-sm text-gray-300"> {{ $project->tasks->count() }}</p>
                        </div>

                    </div>
                </div>

                <!-- Company Address Card -->
                <div class="bg-gray-800 rounded-xl shadow-lg p-6 md:col-span-2">
                    <div class="flex items-center mb-4 text-white">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold">Company Address</h3>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="font-medium text-xs text-gray-400">Address</p>
                            <p class="text-sm text-gray-300">{{$project->client->company_address}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layouts>

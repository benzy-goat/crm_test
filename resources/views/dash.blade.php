<x-layouts>
    <main class="flex-1 overflow-auto">
        <div class="px-4 py-4">
            <div class="bg-gray-800 rounded-xl shadow-lg">
                <div class="p-6">
                    <h2 class="text-2xl font-semibold text-white mb-1">Dashboard</h2>
                    <p class="text-gray-400 text-sm mb-6">Welcome to the dashboard</p>

                    <!-- Info Cards Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4">

                        <!-- Total Users Card -->
                        <div class="bg-gray-700 p-6 rounded-xl shadow-md flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-400 mb-1">Total Users</h3>
                                <p class="text-lg text-blue-600">{{$users}}</p>
                            </div>
                            <div class="w-12 h-12 flex items-center justify-center rounded-full bg-blue-500">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4a4 4 0 100 8 4 4 0 000-8zM16 16v1a2 2 0 01-2 2H8a2 2 0 01-2-2v-1a6 6 0 0112 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Total Clients Card -->
                        <div class="bg-gray-700 p-6 rounded-xl shadow-md flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-400 mb-1">Total Clients</h3>
                                <p class="text-lg text-green-600">{{$clients}}</p>
                            </div>
                            <div class="w-12 h-12 flex items-center justify-center rounded-full bg-green-500">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zM4 14v-2c0-1.104.896-2 2-2h12c1.104 0 2 .896 2 2v2M4 14v6h16v-6M12 4l-4 4"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Total Projects Card -->
                        <div class="bg-gray-700 p-6 rounded-xl shadow-md flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-400 mb-1">Total Projects</h3>
                                <p class="text-lg text-pink-400">{{$projects}}</p>
                            </div>
                            <div class="w-12 h-12 flex items-center justify-center rounded-full bg-purple-500">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 14H4L5 9z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Total Tasks Card -->
                        <div class="bg-gray-700 p-6 rounded-xl shadow-md flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-400 mb-1">Total Tasks</h3>
                                <p class="text-lg text-orange-600">{{$tasks}}</p>
                            </div>
                            <div class="w-12 h-12 flex items-center justify-center rounded-full bg-orange-500">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layouts>

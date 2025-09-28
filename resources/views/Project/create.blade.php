<x-layouts>
    <main class="flex-1 overflow-auto">
        <div class="px-4 py-4">
            <div class="bg-gray-800 rounded-xl shadow-lg">
                <div class="p-3">
                    <h2 class="text-2xl pb-3 font-semibold text-white mb-1">Create Project</h2>

                    <form action="{{route('projects.store')}}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Project Title -->
                            <div class="col-span-1">
                                <label for="title" class="block text-sm font-medium text-gray-400">Project Title</label>
                                <input type="text" id="title" name="title" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="Enter title">
                                @error('title')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Project Status -->
                            <div class="col-span-1">
                                <label for="status" class="block text-sm font-medium text-gray-400">Status</label>
                                <select id="status" name="status" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2">
                                    @foreach($statuses as $s)
                                        <option value="{{$s}}">{{$s}}</option>
                                    @endforeach
                                </select>
                                @error('status')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Client -->
                            <div class="col-span-1">
                                <label for="client" class="block text-sm font-medium text-gray-400">Client</label>
                                <select id="client" name="client_id" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2">
                                    <!-- Options would be dynamically loaded from your clients data -->
                                    @foreach($clients as $s)
                                        <option value="{{$s->id}}">{{$s->contact_name}}</option>
                                    @endforeach
                                </select>
                                @error('client_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Developer -->
                            <div class="col-span-1">
                                <label for="developer" class="block text-sm font-medium text-gray-400">Developer</label>
                                <select id="developer" name="user_id" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2">
                                    <!-- Options would be dynamically loaded from your users/developers data -->
                                    @foreach($users as $s)
                                        <option value="{{$s->id}}">{{$s->name}}</option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Begin Date -->
                            <div class="col-span-1">
                                <label for="begin_date" class="block text-sm font-medium text-gray-400">Begin Date</label>
                                <input type="date" id="begin_date" name="begin" placeholder="" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2">
                                @error('begin')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Deadline -->
                            <div class="col-span-1">
                                <label for="deadline" class="block text-sm font-medium text-gray-400">Deadline</label>
                                <input type="date" id="deadline" name="deadline" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2">
                                @error('deadline')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Project Description -->
                            <div class="col-span-full">
                                <label for="description" class="block text-sm font-medium text-gray-400">Description</label>
                                <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="Enter description"></textarea>
                                @error('description')
                                <p class="text-red-500 text-sm mt-1">{{$message}}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</x-layouts>

<x-layouts>
    <main class="flex-1 overflow-auto">
        <div class="px-4 py-4">
            <div class="bg-gray-800 rounded-xl shadow-lg">
                <div class="p-3">
                    <h2 class="text-2xl pb-3 font-semibold text-white mb-1">Edit Client</h2>

                    <form action="{{route('clients.update',$client->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div class="col-span-1">
                                <label for="contact_name" class="block text-xs font-medium text-gray-400">Contact Name</label>
                                <input type="text" id="contact_name" name="contact_name" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="{{$client->contact_name}}">
                                @error('contact_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-1">
                                <label for="contact_email" class="block text-xs font-medium text-gray-400">Contact Email</label>
                                <input type="email" id="contact_email" name="contact_email" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="{{$client->contact_email}}">
                                @error('contact_email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-1">
                                <label for="contact_phone" class="block text-xs font-medium text-gray-400">Contact Phone</label>
                                <input type="number" id="contact_phone" name="contact_phone" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="{{$client->contact_phone}} ">
                                @error('contact_phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-1">
                                <label for="company_name" class="block text-xs font-medium text-gray-400">Company Name</label>
                                <input type="text" id="company_name" name="company_name" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="{{$client->company_name}}">
                                @error('company_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-1">
                                <label for="company_address" class="block text-xs font-medium text-gray-400">Company Address</label>
                                <input type="text" id="company_address" name="company_address" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="{{$client->company_address}}">
                                @error('company_address')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-1">
                                <label for="company_city" class="block text-xs font-medium text-gray-400">Company City</label>
                                <input type="text" id="company_city" name="company_city" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="{{$client->company_city}}">
                                @error('company_city')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-6 flex justify-center">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-black font-medium py-2 px-5 px-4 rounded-lg transition-colors duration-100">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</x-layouts>

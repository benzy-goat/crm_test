<x-layouts>
    <main class="flex-1 overflow-auto">
        <div class="px-4 py-4">
            <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-2xl font-semibold text-white">Clients</h2>
                        <form action="{{route('clients.create')}}" method="POST">
                            @csrf
                            @method('GET')
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">Add Client</button>

                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="text-sm text-left text-gray-400 table-fixed">
                            <tbody>
                            <tr class="bg-gray-800 text-gray-400 uppercase font-bold text-sm border-b border-gray-700">
                                <td class="py-3 px-6 w-1/5">
                                    NAME
                                </td>
                                <td class="py-3 px-6 w-2/5 ">
                                    EMAIL
                                </td>
                                <td class="py-3 px-6 w-2/5 ">
                                    PHONE
                                </td>
                                <td class="py-3 px-6 w-[8.5%]">
                                    COMPANY NAME
                                </td>
                                <td class="py-3 px-6 w-[8.5%]">
                                    COMPANY ADDRESS
                                </td>
                                <td class="py-3 px-6 w-[8.5%]">
                                    COMPANY CITY
                                </td>
                                <td class="py-3 px-6 w-[8.5%]">
                                    Actions
                                </td>
                            </tr>
                            @foreach ($clients as $client)
                                <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-700 transition-colors duration-200">
                                    <td class="py-1 px-6 font-medium text-white whitespace-nowrap overflow-hidden text-ellipsis">
                                        <div class="text-sm text-white-300 dark:text-gray-100">
                                            <a href="{{ route('clients.show', $client->id) }}"
                                               class="text-white-300 hover:text-red-400 dark:text-white-400 dark:hover:text-indigo-300">
                                                {{ $client->contact_name }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="py-1 px-6 whitespace-nowrap overflow-hidden text-ellipsis text-xs">
                                        {{ $client->contact_email }}
                                    </td>
                                    <td class="py-1 px-6 whitespace-nowrap overflow-hidden text-ellipsis text-xs">
                                        {{ $client->contact_phone }}
                                    </td>
                                    <td class="py-1 px-6 whitespace-nowrap">
                                        {{ $client->company_name }}
                                    </td>
                                    <td class="py-1 px-6 whitespace-nowrap">
                                        {{ $client->company_address}}
                                    </td>
                                    <td class="py-1 px-6 whitespace-nowrap">
                                        {{ $client->company_city}}
                                    </td>

                                    <td class="px-6 py-1 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <a href="{{ route('clients.edit', $client->id) }}"
                                               class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            @can('delete')
                                                <form action="{{route('clients.destroy',$client->id)}}" method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this client?')">

                                                    @method('DELETE')
                                                    @csrf
                                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-1 px-2 rounded transition-colors duration-200">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endcan

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $clients->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        function handleEdit(clientId) {
            const url = `/clients/${clientId}/edit`;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken // Laravel CSRF token for API security
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('client data received:', data);
                })
                .catch(error => {
                    console.error('Error fetching client:', error);
                });
        }
        function handleDelete(clientId) {
            // Placeholder for your delete logic, e.g., showing a confirmation dialog
            console.log(`Delete button clicked for client ID: ${clientId}`);
            alert(`Delete button clicked for client ID: ${clientId}`);
        }
    </script>
</x-layouts>

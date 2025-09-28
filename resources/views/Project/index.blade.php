<x-layouts>
    <main class="flex-1 overflow-auto">
        <div class="px-4 py-4">
            <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-2xl font-semibold text-white">Projects</h2>
                        <form action="{{route('projects.create')}}" method="POST">
                            @csrf
                            @method('GET')
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">Add Project</button>

                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="text-sm text-left text-gray-400 table-fixed">
                            <tbody>
                            <tr class="bg-gray-800 text-gray-400 uppercase font-bold text-sm border-b border-gray-700">
                                <td class="py-1 px-6 w-1/5">
                                    Title
                                </td>

                                <td class="py-1 px-6 w-2/5 ">
                                    Description
                                </td>
                                <td class="py-1 px-6 w-[8.5%]">
                                    Status
                                </td>
                                <td class="py-1 px-6 w-[8.5%]">
                                    Client
                                </td>
                                <td class="py-1 px-6 w-[8.5%]">
                                    Developer
                                </td>
                                <td class="py-1 px-6 w-[8.5%]">
                                    Begin
                                </td>
                                <td class="py-1 px-6 w-[8.5%]">
                                    DeadLine
                                </td>
                                <td class="py-1 px-6 w-[8.5%]">
                                    Actions
                                </td>
                            </tr>
                            @foreach ($projects as $project)
                                <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-700 transition-colors duration-200">
                                    <td class="py-2 px-6 font-medium text-white whitespace-nowrap overflow-hidden text-ellipsis">
                                        <div class="text-sm text-white-300 dark:text-gray-100">
                                            <a href="{{ route('projects.show', $project->id) }}"
                                               class="text-white-300 hover:text-red-400 dark:text-white-400 dark:hover:text-indigo-300">
                                                {{ $project->title }}
                                            </a>
                                        </div>
                                    </td>
                                    <td class="py-2 px-6 whitespace-nowrap overflow-hidden text-ellipsis text-xs">
                                        {{ $project->description }}
                                    </td>
                                    <td class="py-2 px-6">
                                        {{ $project->status }}
                                    </td>
                                    <td class="py-2 px-6 whitespace-nowrap">
                                        {{ $project->client->contact_name }}
                                    </td>
                                    <td class="py-2 px-6">
                                        {{ $project->user->firstName }}
                                    </td>
                                    <td class="py-2 px-6 whitespace-nowrap">
                                        @php
                                            try {
                                                $beginDate = \Carbon\Carbon::parse($project->begin);
                                                $beginFormatted = $beginDate->format('M ,d, Y');
                                            } catch (\Exception $e) {
                                                $beginFormatted = 'Invalid Date';
                                            }
                                        @endphp
                                        {{ $beginFormatted }}
                                    </td>
                                    <td class="py-1 px-6 whitespace-nowrap">
                                        @php
                                            try {
                                                $deadlineDate = \Carbon\Carbon::parse($project->deadline);
                                                $deadlineFormatted = $deadlineDate->format('M ,d, Y');
                                            } catch (\Exception $e) {
                                                $deadlineFormatted = 'Invalid Date';
                                            }
                                        @endphp
                                        {{ $deadlineFormatted }}

                                    </td>
{{--                                    <td class="py-4 px-6">--}}
{{--                                        <div class="flex flex-col space-y-2">--}}
{{--                                            <div class="flex space-x-2">--}}
                                    <td class="px-6 py-1 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <a href="{{ route('projects.edit', $project->id) }}"
                                               class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            @can('delete')
                                                <form action="{{route('projects.destroy',$project->id)}}" method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this project?')">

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

                Pagination Links
                <div class="mt-4">
                    {{ $projects->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
        </div>
    </main>

    <script>
        function handleEdit(projectId) {
            const url = `/projects/${projectId}/edit`;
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
                    console.log('Project data received:', data);
                })
                .catch(error => {
                    console.error('Error fetching project:', error);
                });
        }
        function handleDelete(projectId) {
            // Placeholder for your delete logic, e.g., showing a confirmation dialog
            console.log(`Delete button clicked for project ID: ${projectId}`);
            alert(`Delete button clicked for project ID: ${projectId}`);
        }
    </script>
</x-layouts>

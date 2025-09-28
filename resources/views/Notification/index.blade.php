<x-layouts>
    <main class="flex-1 overflow-auto">
        <div class="px-4 py-4">
            <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <div class="p-6">

                    <div class="overflow-x-auto">

                        @php
                            $noti = auth()->user()->unreadNotifications;
                            $count = $noti->count();
                        @endphp
                        @if($count > 0)
                        <form action="{{route('DeleteNotifications')}}" method="POST">
                            @method('DELETE')
                            @csrf
                            <button type="submit" class="bg-purple-800 hover:bg-blue-700 text-white text-xs font-bold py-1 px-2 rounded transition-colors duration-200">
                                Mark All As Read
                            </button>
                        </form>
                        @endif
                        <table class="text-sm text-left text-gray-400 table-fixed">
                            <tbody>
                            <tr class="bg-gray-800 text-gray-400 uppercase font-bold text-sm border-b border-gray-700">
                                <td class="py-3 px-6 w-1/5">
                                    TITLE
                                </td>
                                <td class="py-3 px-6 w-2/5 ">
                                    TYPE
                                </td>
                                <td class="py-3 whitespace-nowrap px-6 w-[30.5%]">
                                    SENT AT
                                </td>
                                <td class="py-3 px-6 w-[8.5%]">
                                    ACTION
                                </td>

                            </tr>
                            @forelse($noti as $notif)
                                <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-700 transition-colors duration-200">

                                    <td class="py-1 px-6 whitespace-nowrap">
                                        {{ $notif->data[0]}}
                                    </td>
                                    <td class="py-1 px-9 whitespace-nowrap overflow-hidden text-ellipsis text-xs">
                                        {{ class_basename($notif->type) }}
                                    </td>
                                    <td class="py-1 px-1 whitespace-nowrap">
                                        {{ $notif->created_at->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-1 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">

                                                <form action="{{route('notifications',$notif->id)}}" method="POST">
                                                    @method('PUT')
                                                    @csrf
                                                    <button type="submit" class="bg-blue-300 hover:bg-blue-700 text-white text-xs font-bold py-1 px-2 rounded transition-colors duration-200">
                                                        Mark As Read
                                                    </button>
                                                </form>


                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7"
                                        class="px-6 py-4 whitespace-nowrap text-center text-lg text-gray-500 dark:text-gray-800">
                                        No notifications found
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
{{--                        {{ $noti->links('pagination::tailwind') }}--}}
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layouts>

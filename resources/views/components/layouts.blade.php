<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> Projects</title>
    {{-- Assuming Tailwind is set up via Vite --}}
    @vite(['resources/css/app.css'])
    <style>
        .ping-animation {
            animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        @keyframes ping {
            75%, 100% {
                transform: scale(2);
                opacity: 0;
            }
        }
    </style>
</head>
<body class="bg-gray-900 text-white font-sans">

<!-- Top Header -->
<header class="bg-gray-800 p-4 flex items-center justify-between border-b border-gray-700">
    <div class="flex items-center space-x-4">
        <!-- Hamburger/Menu Icon -->
        <button class="md:hidden text-gray-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
        </button>
        <h1 class="text-xl font-semisolid text-blue-500">Laravel</h1>
    </div>
    <div class="flex items-center space-x-4">
        <!-- Notification Icon -->
        <a href="/notifications" class="relative text-gray-400 hover:text-white transition-colors duration-200">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M15 17H9a6 6 0 0112 0H15zm2-10V4a2 2 0 00-2-2h-2a2 2 0 00-2 2v3a5 5 0 00-4 4v2a3 3 0 01-3 3h18a3 3 0 01-3-3v-2a5 5 0 00-4-4z"></path>
            </svg>
            @php
                $noti = auth()->user()->unreadNotifications;
                $count = $noti->count();
            @endphp
            @if($count > 0)
                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full -translate-y-1/2 translate-x-1/2">
                    {{ $count }}
                </span>
            @endif
        </a>

        <!-- User Profile and Icons -->
        <span class="text-lg text-blue-500">@php echo auth()->user()->firstName @endphp</span>

        <!-- Logout Form/Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center font-semisolid text-green-500 hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                Logout
            </button>
        </form>
    </div>
</header>

<!-- Main Flex Container for Sidebar and Content -->
<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-48 bg-gray-800 border-r border-gray-700 hidden md:block">
        <nav class="p-4 space-y-2">
            <a href="/dash" class="flex items-center p-2 rounded-lg text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7-2 2M5 10v10a1 1 0 001 1h3m10-11l2 2m0 0l2 2m0 0v10a1 1 0 01-1 1h-3"></path>
                </svg>
                Dashboard
            </a>
            @can('delete')
                <a href="/users" class="flex items-center p-2 rounded-lg text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4a4 4 0 100 8 4 4 0 000-8zM16 16v1a2 2 0 01-2 2H8a2 2 0 01-2-2v-1a6 6 0 0112 0z"></path>
                    </svg>
                    Users
                </a>
            @endcan
            <a href="/clients" class="flex items-center p-2 rounded-lg text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Clients
            </a>
            <a href="/tasks" class="flex items-center p-2 rounded-lg text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                Tasks
            </a>
            <a href="/projects" class="flex items-center p-2 rounded-lg text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
                Projects
            </a>
        </nav>
    </aside>

    <!-- Main Content Area -->
    {{$slot}}
</div>


</body>
</html>

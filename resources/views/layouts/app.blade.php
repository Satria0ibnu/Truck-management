{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Truck Management') }} - @yield('title', 'Dashboard')</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js untuk interaktivitas --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')
</head>

<body class="bg-gray-50">
    {{-- Header / Navbar --}}
    <header class="top-0 z-50 sticky bg-white shadow-sm">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="flex justify-between items-center h-16">
                {{-- Logo & Brand --}}
                <div class="flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span class="font-bold text-gray-900 text-xl">Truck Management</span>
                    </a>


                </div>

                {{-- Right Side --}}
                <div class="flex items-center space-x-4">
                    {{-- Notifications --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                            class="relative hover:bg-gray-100 p-2 rounded-full text-gray-500 hover:text-gray-700 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>
                            @if (($expiringKirCount ?? 0) > 0 || ($expiringSimCount ?? 0) > 0)
                                <span class="top-1 right-1 absolute bg-red-500 rounded-full w-2 h-2"></span>
                            @endif
                        </button>

                        {{-- Notification Dropdown --}}
                        <div x-show="open" @click.away="open = false" x-transition
                            class="right-0 absolute bg-white shadow-lg mt-2 border border-gray-200 rounded-lg w-80 overflow-hidden">
                            <div class="bg-gray-50 p-4 border-b">
                                <h3 class="font-semibold text-gray-900">Notifikasi</h3>
                            </div>
                            <div class="max-h-96 overflow-y-auto">
                                @if (($expiringKirCount ?? 0) > 0)
                                    <a href="" class="block hover:bg-gray-50 p-4 border-b">
                                        <div class="flex items-start gap-3">
                                            <div class="bg-yellow-100 p-2 rounded-full">
                                                <svg class="w-4 h-4 text-yellow-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-medium text-gray-900 text-sm">KIR Akan Habis</p>
                                                <p class="text-gray-600 text-xs">{{ $expiringKirCount }} truck
                                                    memerlukan perpanjangan KIR</p>
                                            </div>
                                        </div>
                                    </a>
                                @endif

                                @if (($expiringSimCount ?? 0) > 0)
                                    <a href="" class="block hover:bg-gray-50 p-4 border-b">
                                        <div class="flex items-start gap-3">
                                            <div class="bg-orange-100 p-2 rounded-full">
                                                <svg class="w-4 h-4 text-orange-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-medium text-gray-900 text-sm">SIM Akan Habis</p>
                                                <p class="text-gray-600 text-xs">{{ $expiringSimCount }} driver
                                                    memerlukan perpanjangan SIM</p>
                                            </div>
                                        </div>
                                    </a>
                                @endif

                                @if (($expiringKirCount ?? 0) == 0 && ($expiringSimCount ?? 0) == 0)
                                    <div class="p-8 text-center">
                                        <svg class="mx-auto mb-2 w-12 h-12 text-gray-300" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                            </path>
                                        </svg>
                                        <p class="text-gray-500 text-sm">Tidak ada notifikasi</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>



                    {{-- Mobile Menu Button --}}
                    <button x-data @click="$dispatch('toggle-mobile-menu')"
                        class="md:hidden hover:bg-gray-100 p-2 rounded-lg text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>


        </div>
    </header>

    {{-- Main Content --}}
    <main>
        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="mx-auto mt-4 px-4 sm:px-6 lg:px-8 max-w-7xl">
                <div class="bg-green-50 p-4 border-green-400 border-l-4 rounded-lg">
                    <div class="flex">
                        <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <p class="ml-3 text-green-700 text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-auto mt-4 px-4 sm:px-6 lg:px-8 max-w-7xl">
                <div class="bg-red-50 p-4 border-red-400 border-l-4 rounded-lg">
                    <div class="flex">
                        <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <p class="ml-3 text-red-700 text-sm">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Page Content --}}
        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>

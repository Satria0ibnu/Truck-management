{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-8 min-h-screen">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            {{-- Header --}}
            <div class="mb-8">
                <h1 class="font-bold text-gray-900 text-3xl">Dashboard</h1>
                <p class="mt-2 text-gray-600 text-sm">Ringkasan data operasional hari ini - {{ now()->format('d F Y') }}</p>
            </div>

            {{-- Stats Cards --}}
            <div class="gap-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 mb-8">
                {{-- Total Trip Hari Ini --}}
                <div class="bg-white shadow-sm hover:shadow-md p-6 border border-gray-200 rounded-lg transition-shadow">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-600 text-sm">Trip Hari Ini</p>
                            <p class="mt-2 font-bold text-gray-900 text-3xl">{{ $totalTripToday }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Total Truck --}}
                <div class="bg-white shadow-sm hover:shadow-md p-6 border border-gray-200 rounded-lg transition-shadow">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-600 text-sm">Total </p>
                            <p class="mt-2 font-bold text-gray-900 text-3xl">{{ array_sum($truckStatus) }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Expiring Documents Cards --}}
            <div class="gap-6 grid grid-cols-1 md:grid-cols-2 mb-8">
                {{-- KIR Akan Habis Card --}}
                <div class="bg-white shadow-sm border-yellow-400 border-l-4 rounded-lg overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center gap-3">
                                <div class="bg-yellow-100 p-3 rounded-full">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg">KIR Akan Habis</h3>
                                    <p class="text-gray-500 text-sm">Masa berlaku dalam 30 hari</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-yellow-600 text-3xl">{{ $expiringKirCount }}</p>
                                <p class="text-gray-500 text-xs">Truck</p>
                            </div>
                        </div>

                        @if ($expiringKirCount > 0)
                            <div class="bg-yellow-50 mb-4 p-4 rounded-lg">
                                <p class="mb-2 font-medium text-yellow-800 text-sm">⚠️ Segera perpanjang KIR untuk:</p>
                                <p class="text-yellow-700 text-xs">{{ $expiringKirCount }} unit truck memerlukan
                                    perpanjangan KIR</p>
                            </div>
                            <a href=""
                                class="block bg-yellow-500 hover:bg-yellow-600 px-4 py-2 rounded-lg w-full font-medium text-white text-center transition-colors">
                                Lihat Detail Truck
                            </a>
                        @else
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <p class="font-medium text-green-700 text-sm">✓ Semua KIR masih berlaku</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- SIM Akan Habis Card --}}
                <div class="bg-white shadow-sm border-orange-400 border-l-4 rounded-lg overflow-hidden">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <div class="flex items-center gap-3">
                                <div class="bg-orange-100 p-3 rounded-full">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg">SIM Akan Habis</h3>
                                    <p class="text-gray-500 text-sm">Masa berlaku dalam 30 hari</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-orange-600 text-3xl">{{ $expiringSimCount }}</p>
                                <p class="text-gray-500 text-xs">Driver</p>
                            </div>
                        </div>

                        @if ($expiringSimCount > 0)
                            <div class="bg-orange-50 mb-4 p-4 rounded-lg">
                                <p class="mb-2 font-medium text-orange-800 text-sm">⚠️ Segera perpanjang SIM untuk:</p>
                                <p class="text-orange-700 text-xs">{{ $expiringSimCount }} driver memerlukan perpanjangan
                                    SIM</p>
                            </div>
                            <a href=""
                                class="block bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-lg w-full font-medium text-white text-center transition-colors">
                                Lihat Detail Driver
                            </a>
                        @else
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <p class="font-medium text-green-700 text-sm">✓ Semua SIM masih berlaku</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Status Truck & Quick Actions Section --}}
            <div class="gap-6 grid grid-cols-1 lg:grid-cols-2">
                {{-- Status Truck Chart --}}
                <div class="bg-white shadow-sm p-6 border border-gray-200 rounded-lg">
                    <h2 class="mb-4 font-semibold text-gray-900 text-lg">Status Truck</h2>

                    <div class="space-y-4">
                        {{-- Available --}}
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="bg-green-500 rounded-full w-3 h-3"></div>
                                    <span class="font-medium text-gray-700 text-sm">Available</span>
                                </div>
                                <span class="font-bold text-gray-900 text-sm">{{ $truckStatus['available'] }}</span>
                            </div>
                            <div class="bg-gray-200 rounded-full w-full h-2">
                                <div class="bg-green-500 rounded-full h-2 transition-all"
                                    style="width: {{ array_sum($truckStatus) > 0 ? ($truckStatus['available'] / array_sum($truckStatus)) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>

                        {{-- On Trip --}}
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="bg-blue-500 rounded-full w-3 h-3"></div>
                                    <span class="font-medium text-gray-700 text-sm">On Trip</span>
                                </div>
                                <span class="font-bold text-gray-900 text-sm">{{ $truckStatus['on_trip'] }}</span>
                            </div>
                            <div class="bg-gray-200 rounded-full w-full h-2">
                                <div class="bg-blue-500 rounded-full h-2 transition-all"
                                    style="width: {{ array_sum($truckStatus) > 0 ? ($truckStatus['on_trip'] / array_sum($truckStatus)) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>

                        {{-- Maintenance --}}
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="bg-red-500 rounded-full w-3 h-3"></div>
                                    <span class="font-medium text-gray-700 text-sm">Maintenance</span>
                                </div>
                                <span class="font-bold text-gray-900 text-sm">{{ $truckStatus['maintenance'] }}</span>
                            </div>
                            <div class="bg-gray-200 rounded-full w-full h-2">
                                <div class="bg-red-500 rounded-full h-2 transition-all"
                                    style="width: {{ array_sum($truckStatus) > 0 ? ($truckStatus['maintenance'] / array_sum($truckStatus)) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="bg-white shadow-sm p-6 border border-gray-200 rounded-lg">
                    <h2 class="mb-4 font-semibold text-gray-900 text-lg">Quick Actions</h2>

                    <div class="gap-4 grid grid-cols-2">
                        <a href=""
                            class="group flex flex-col justify-center items-center hover:bg-blue-50 p-4 border-2 border-gray-300 hover:border-blue-500 border-dashed rounded-lg transition-all">
                            <svg class="mb-2 w-10 h-10 text-gray-400 group-hover:text-blue-500" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                            <span class="font-medium text-gray-700 group-hover:text-blue-600 text-sm">Buat Trip Baru</span>
                        </a>

                        <a href="}"
                            class="group flex flex-col justify-center items-center hover:bg-green-50 p-4 border-2 border-gray-300 hover:border-green-500 border-dashed rounded-lg transition-all">
                            <svg class="mb-2 w-10 h-10 text-gray-400 group-hover:text-green-500" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            <span class="font-medium text-gray-700 group-hover:text-green-600 text-sm">Kelola Truck</span>
                        </a>

                        <a href=""
                            class="group flex flex-col justify-center items-center hover:bg-purple-50 p-4 border-2 border-gray-300 hover:border-purple-500 border-dashed rounded-lg transition-all">
                            <svg class="mb-2 w-10 h-10 text-gray-400 group-hover:text-purple-500" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <span class="font-medium text-gray-700 group-hover:text-purple-600 text-sm">Kelola
                                Driver</span>
                        </a>

                        <a href=""
                            class="group flex flex-col justify-center items-center hover:bg-orange-50 p-4 border-2 border-gray-300 hover:border-orange-500 border-dashed rounded-lg transition-all">
                            <svg class="mb-2 w-10 h-10 text-gray-400 group-hover:text-orange-500" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                            <span class="font-medium text-gray-700 group-hover:text-orange-600 text-sm">Lihat
                                Laporan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

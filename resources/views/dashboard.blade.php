<x-app-layout>
    @section('title', 'Dashboard')

    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Selamat datang kembali, {{ Auth::user()->name }}! 👋</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Events -->
                <div class="stat-card">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-gray-900">{{ $totalEvents }}</div>
                            <div class="text-sm text-gray-500">Total Event Diikuti</div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="stat-card">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-gray-900">{{ $upcomingEvents }}</div>
                            <div class="text-sm text-gray-500">Event Mendatang</div>
                        </div>
                    </div>
                </div>

                <!-- Past Events -->
                <div class="stat-card">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-gray-900">{{ $pastEvents }}</div>
                            <div class="text-sm text-gray-500">Event Selesai</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Events Table -->
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900">Event yang Saya Ikuti</h2>
                <a href="{{ route('events.index') }}" class="btn-secondary text-sm px-4 py-2">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Cari Event Baru
                </a>
            </div>

            @if($myEvents->count() > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Terdaftar Pada</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myEvents as $event)
                        <tr>
                            <td>
                                <div class="font-semibold text-gray-900">{{ $event->title }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">{{ Str::limit($event->description, 60) }}</div>
                            </td>
                            <td>
                                <div class="text-gray-700">{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</div>
                                <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($event->event_date)->format('H:i') }} WIB</div>
                            </td>
                            <td>
                                @if(\Carbon\Carbon::parse($event->event_date)->isPast())
                                    <span class="badge badge-amber">Selesai</span>
                                @else
                                    <span class="badge badge-green">Terdaftar</span>
                                @endif
                            </td>
                            <td class="text-gray-500">{{ \Carbon\Carbon::parse($event->registered_at)->format('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ route('events.show', $event->id) }}" class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">Detail →</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                    <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Belum ada event</h3>
                <p class="text-gray-500 mb-6">Anda belum mendaftar event apapun. Yuk jelajahi event yang tersedia!</p>
                <a href="{{ route('events.index') }}" class="btn-primary">Jelajahi Event</a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

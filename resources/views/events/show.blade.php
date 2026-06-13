<x-app-layout>
    @section('title', $event->title)

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Back link -->
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-indigo-600 text-sm font-medium mb-6 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Daftar Event
            </a>

            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                <div class="h-3 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                <div class="p-8">
                    <!-- Badges -->
                    <div class="flex items-center gap-2 mb-4">
                        <span class="badge badge-indigo">
                            {{ $event->event_date->format('d M Y') }}
                        </span>
                        <span class="badge badge-green">
                            {{ $event->event_date->format('H:i') }} WIB
                        </span>
                        @if($event->event_date->isPast())
                            <span class="badge badge-amber">Event Selesai</span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $event->title }}</h1>

                    <!-- Description -->
                    <div class="prose prose-gray max-w-none mb-8">
                        <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $event->description }}</p>
                    </div>

                    <!-- Event Info -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8 p-4 bg-gray-50 rounded-xl">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400 uppercase font-semibold">Tanggal</div>
                                <div class="text-sm font-medium text-gray-900">{{ $event->event_date->format('l, d F Y') }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400 uppercase font-semibold">Waktu</div>
                                <div class="text-sm font-medium text-gray-900">{{ $event->event_date->format('H:i') }} WIB</div>
                            </div>
                        </div>
                    </div>

                    <!-- Register Button -->
                    @if($isRegistered)
                        <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-xl">
                            <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <div class="font-semibold text-green-800">Anda sudah terdaftar di event ini</div>
                                <div class="text-sm text-green-600">Email konfirmasi telah dikirim ke email Anda.</div>
                            </div>
                        </div>
                    @elseif(!$event->event_date->isPast())
                        <form action="{{ route('events.register', $event->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-primary w-full py-4 rounded-xl text-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                Daftar Sekarang
                            </button>
                        </form>
                    @else
                        <div class="p-4 bg-gray-50 border border-gray-200 rounded-xl text-center">
                            <span class="text-gray-500 font-medium">Event ini sudah selesai</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

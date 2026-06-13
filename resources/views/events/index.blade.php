<x-app-layout>
    @section('title', 'Daftar Event')

    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Daftar Event</h1>
        <p class="text-sm text-gray-500 mt-1">Temukan dan daftar event yang menarik</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($events->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($events as $event)
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden card-hover">
                    <div class="h-2 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="badge badge-indigo">{{ $event->event_date->format('d M Y') }}</span>
                            @if($event->event_date->isPast())
                                <span class="badge badge-amber">Selesai</span>
                            @else
                                <span class="badge badge-green">Buka</span>
                            @endif
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $event->title }}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-4">{{ Str::limit($event->description, 120) }}</p>
                        <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                            <span class="text-sm text-gray-400">{{ $event->event_date->format('H:i') }} WIB</span>
                            <a href="{{ route('events.show', $event->id) }}" class="text-indigo-600 font-semibold text-sm hover:text-indigo-700 transition">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-8">{{ $events->links() }}</div>
            @else
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Belum ada event</h3>
                <p class="text-gray-500">Saat ini belum ada event yang tersedia.</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

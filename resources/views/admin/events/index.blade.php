<x-app-layout>
    @section('title', 'Kelola Event')

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Kelola Event</h1>
                <p class="text-sm text-gray-500 mt-1">Tambah, edit, dan hapus event</p>
            </div>
            <a href="{{ route('admin.events.create') }}" class="btn-primary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Tambah Event
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($events->count() > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul Event</th>
                            <th>Tanggal</th>
                            <th>Peserta</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                        <tr>
                            <td class="text-gray-400 font-mono text-xs">{{ $event->id }}</td>
                            <td>
                                <div class="font-semibold text-gray-900">{{ $event->title }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">{{ Str::limit($event->description, 50) }}</div>
                            </td>
                            <td>
                                <div class="text-gray-700">{{ $event->event_date->format('d M Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $event->event_date->format('H:i') }} WIB</div>
                            </td>
                            <td>
                                <span class="badge badge-indigo">{{ $event->registrations_count ?? $event->registrations()->count() }}</span>
                            </td>
                            <td>
                                @if($event->event_date->isPast())
                                    <span class="badge badge-amber">Selesai</span>
                                @else
                                    <span class="badge badge-green">Aktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.events.edit', $event) }}" class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">Edit</a>
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $events->links() }}</div>
            @else
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Belum ada event</h3>
                <p class="text-gray-500 mb-6">Mulai buat event pertama Anda</p>
                <a href="{{ route('admin.events.create') }}" class="btn-primary">Tambah Event</a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

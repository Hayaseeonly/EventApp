<x-app-layout>
    @section('title', 'Edit Event')

    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Edit Event</h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-indigo-600 text-sm font-medium mb-6 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>

            <div class="bg-white rounded-2xl border border-gray-100 p-8">
                <form action="{{ route('admin.events.update', $event) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Event</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition text-sm">
                            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                            <textarea name="description" id="description" rows="5" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition text-sm">{{ old('description', $event->description) }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="event_date" class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal & Waktu</label>
                            <input type="datetime-local" name="event_date" id="event_date"
                                value="{{ old('event_date', $event->event_date->format('Y-m-d\TH:i')) }}" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition text-sm">
                            @error('event_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="submit" class="btn-primary flex-1 py-3">Update Event</button>
                            <a href="{{ route('admin.events.index') }}" class="btn-secondary px-6 py-3">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

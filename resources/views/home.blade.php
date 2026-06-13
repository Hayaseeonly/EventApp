@extends('layouts.guest-full')

@section('title', 'Temukan Event Terbaik')

@section('body')
<!-- Navigation Bar -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-200/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="font-bold text-xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">EventApp</span>
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary px-5 py-2.5 rounded-xl text-white text-sm font-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 font-medium text-sm transition">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5 rounded-xl text-white text-sm font-semibold">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center hero-pattern overflow-hidden pt-16">
    <!-- Floating decorative elements -->
    <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-300/20 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-300/20 rounded-full blur-3xl animate-float" style="animation-delay: -3s;"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        <div class="text-center max-w-4xl mx-auto">
            <div class="inline-flex items-center gap-2 badge-indigo px-4 py-2 rounded-full mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Platform Event #1 di Indonesia
            </div>

            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-gray-900 leading-tight mb-6">
                Temukan <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Event</span>
                <br>Terbaik untuk Anda
            </h1>

            <p class="text-xl text-gray-500 mb-10 max-w-2xl mx-auto leading-relaxed">
                Jelajahi berbagai event menarik mulai dari workshop, seminar, hackathon, dan meetup teknologi. Daftar mudah, konfirmasi instan.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @auth
                    <a href="{{ route('events.index') }}" class="btn-primary px-8 py-4 rounded-2xl text-white text-lg font-semibold inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Lihat Semua Event
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary px-8 py-4 rounded-2xl text-white text-lg font-semibold inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        Daftar Sekarang — Gratis
                    </a>
                    <a href="{{ route('login') }}" class="btn-secondary px-8 py-4 rounded-2xl text-lg font-semibold inline-flex items-center gap-2">
                        Sudah punya akun? Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-12 bg-white border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ $events->count() }}+</div>
                <div class="text-sm text-gray-500 mt-1">Event Tersedia</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">500+</div>
                <div class="text-sm text-gray-500 mt-1">Peserta Aktif</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">50+</div>
                <div class="text-sm text-gray-500 mt-1">Pembicara Expert</div>
            </div>
            <div>
                <div class="text-3xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">100%</div>
                <div class="text-sm text-gray-500 mt-1">Gratis Terdaftar</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Events Section -->
@if($events->count() > 0)
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-3">Event Mendatang</h2>
            <p class="text-gray-500 text-lg">Jangan lewatkan event-event menarik yang akan datang</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
            <div class="glass-card rounded-2xl p-6 card-hover">
                <div class="flex items-center gap-2 mb-4">
                    <span class="badge badge-indigo">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $event->event_date->format('d M Y') }}
                    </span>
                    <span class="badge badge-green">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $event->event_date->format('H:i') }}
                    </span>
                </div>

                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $event->title }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-4">{{ Str::limit($event->description, 100) }}</p>

                @auth
                    <a href="{{ route('events.show', $event->id) }}" class="inline-flex items-center gap-1 text-indigo-600 font-semibold text-sm hover:text-indigo-700 transition">
                        Lihat Detail
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-indigo-600 font-semibold text-sm hover:text-indigo-700 transition">
                        Login untuk Daftar
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                @endauth
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Footer -->
<footer class="bg-gray-900 text-gray-400 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="flex items-center justify-center gap-2 mb-4">
            <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <span class="font-bold text-lg text-white">EventApp</span>
        </div>
        <p class="text-sm">&copy; {{ date('Y') }} EventApp. Dibuat dengan ❤️ untuk tes teknis.</p>
    </div>
</footer>
@endsection

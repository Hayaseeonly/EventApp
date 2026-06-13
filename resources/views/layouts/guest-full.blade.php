<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="EventApp - Platform pendaftaran event terbaik. Temukan dan daftar berbagai event menarik.">

        <title>{{ config('app.name', 'EventApp') }} - @yield('title', 'Temukan Event Terbaik')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }

            .gradient-bg {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
            .hero-pattern {
                background-image: radial-gradient(circle at 25% 25%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                                  radial-gradient(circle at 75% 75%, rgba(139, 92, 246, 0.15) 0%, transparent 50%);
            }
            .card-hover {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .card-hover:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            }
            .animate-float {
                animation: float 6s ease-in-out infinite;
            }
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }
            .btn-primary {
                background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
                transition: all 0.3s ease;
            }
            .btn-primary:hover {
                background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
                transform: translateY(-1px);
                box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
            }
            .btn-secondary {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(99, 102, 241, 0.2);
                transition: all 0.3s ease;
            }
            .btn-secondary:hover {
                background: rgba(255, 255, 255, 1);
                border-color: rgba(99, 102, 241, 0.5);
                transform: translateY(-1px);
            }
            .badge {
                display: inline-flex;
                align-items: center;
                padding: 0.25rem 0.75rem;
                border-radius: 9999px;
                font-size: 0.75rem;
                font-weight: 600;
            }
            .badge-indigo {
                background: rgba(99, 102, 241, 0.1);
                color: #6366f1;
            }
            .badge-green {
                background: rgba(34, 197, 94, 0.1);
                color: #16a34a;
            }
            .badge-amber {
                background: rgba(245, 158, 11, 0.1);
                color: #d97706;
            }
            .badge-red {
                background: rgba(239, 68, 68, 0.1);
                color: #dc2626;
            }

            /* Flash messages */
            .flash-success {
                background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(34, 197, 94, 0.05) 100%);
                border: 1px solid rgba(34, 197, 94, 0.3);
                color: #15803d;
            }
            .flash-warning {
                background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.05) 100%);
                border: 1px solid rgba(245, 158, 11, 0.3);
                color: #b45309;
            }
            .flash-error {
                background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
                border: 1px solid rgba(239, 68, 68, 0.3);
                color: #b91c1c;
            }

            .stat-card {
                background: white;
                border-radius: 1rem;
                padding: 1.5rem;
                border: 1px solid rgba(0,0,0,0.05);
                transition: all 0.3s ease;
            }
            .stat-card:hover {
                box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            }

            .table-container {
                background: white;
                border-radius: 1rem;
                overflow: hidden;
                border: 1px solid rgba(0,0,0,0.05);
            }
            .table-container table {
                width: 100%;
            }
            .table-container th {
                background: #f8fafc;
                padding: 0.75rem 1rem;
                text-align: left;
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #64748b;
                border-bottom: 1px solid #e2e8f0;
            }
            .table-container td {
                padding: 0.875rem 1rem;
                border-bottom: 1px solid #f1f5f9;
                font-size: 0.875rem;
            }
            .table-container tbody tr:hover {
                background: #f8fafc;
            }
            .table-container tbody tr:last-child td {
                border-bottom: none;
            }
        </style>
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-gray-50">
        @yield('body')
        @stack('scripts')
    </body>
</html>

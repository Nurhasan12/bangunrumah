<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? 'bangunrumah' }} — Manajemen Proyek Konstruksi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        },
                        slate: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .table-row-hover:hover {
            background-color: #f8fafc;
        }

        .modal-backdrop {
            background-color: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(4px);
        }
    </style>
</head>

<body class="h-full bg-slate-50 font-sans antialiased text-slate-800" x-data="{ sidebarOpen: false }">

    <!-- Mobile overlay -->
    <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="sidebarOpen = false"
        class="fixed inset-0 bg-slate-900/50 z-30 lg:hidden" x-cloak>
    </div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed top-0 left-0 h-full w-60 bg-slate-900 text-white z-40 transition-transform duration-250 ease-in-out lg:translate-x-0 flex flex-col border-r border-slate-800 shadow-xl">

        <!-- Logo -->
        <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-800">
            <div
                class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-600 to-brand-800 flex items-center justify-center shadow-md shadow-brand-600/20 group-hover:scale-105 transition-transform overflow-hidden p-2">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div>
                <div class="font-bold text-sm tracking-tight text-white">BangunRumah</div>
                <div class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Manajemen Proyek</div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
            <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-500 px-2 mb-2">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}"
                class="group flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-200' }}">
                <i data-lucide="layout-dashboard"
                    class="w-4 h-4 shrink-0 transition-transform group-hover:scale-105"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.projects.index') }}"
                class="group flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.projects.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-200' }}">
                <i data-lucide="folder-kanban" class="w-4 h-4 shrink-0 transition-transform group-hover:scale-105"></i>
                <span>Proyek</span>
            </a>

            <a href="{{ route('admin.cashflow.index') }}"
                class="group flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.cashflow.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-200' }}">
                <i data-lucide="wallet-cards" class="w-4 h-4 shrink-0 transition-transform group-hover:scale-105"></i>
                <span>Arus Kas & Keuangan</span>
            </a>

            <a href="{{ route('admin.workers.index') }}"
                class="group flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.workers.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-200' }}">
                <i data-lucide="users" class="w-4 h-4 shrink-0 transition-transform group-hover:scale-105"></i>
                <span>Tenaga Kerja</span>
            </a>

            @if (auth()->user()?->isAdmin())
                <a href="{{ route('admin.users.index') }}"
                    class="group flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.users.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-200' }}">
                    <i data-lucide="shield-check"
                        class="w-4 h-4 shrink-0 transition-transform group-hover:scale-105"></i>
                    <span>Manajemen User</span>
                </a>

                <a href="{{ route('admin.landing.index') }}"
                    class="group flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('admin.landing.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-200' }}">
                    <i data-lucide="globe"
                        class="w-4 h-4 shrink-0 transition-transform group-hover:scale-105"></i>
                    <span>Kelola Landing Page</span>
                </a>
            @endif

            <div class="pt-4">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-500 px-2 mb-2">Lainnya</p>
            </div>

            <a href="{{ route('profile.edit') }}"
                class="group flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold transition-all {{ request()->routeIs('profile.*') || request()->routeIs('security.*') || request()->routeIs('appearance.*') ? 'bg-primary-600 text-white shadow-sm' : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-200' }}">
                <i data-lucide="settings" class="w-4 h-4 shrink-0 transition-transform group-hover:scale-105"></i>
                <span>Pengaturan Akun</span>
            </a>
        </nav>

        <!-- User Info -->
        <div class="px-3 py-3 border-t border-slate-800">
            <div class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg hover:bg-slate-800/80 transition-colors">
                <div
                    class="w-7 h-7 rounded-full bg-primary-500 flex items-center justify-center text-[11px] font-bold text-white shrink-0 shadow-inner">
                    {{ auth()->user()?->initials() ?? 'A' }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ auth()->user()?->name ?? 'Admin' }}</p>
                    <p class="text-[10px] text-slate-400 truncate capitalize">{{ auth()->user()?->role ?? 'admin' }}
                    </p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="text-slate-400 hover:text-red-400 transition-colors p-1 rounded-md hover:bg-slate-700"
                        title="Logout">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main content -->
    <div class="lg:pl-60 flex flex-col min-h-screen">

        <!-- Top bar -->
        <header
            class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80 h-13 flex items-center px-4 sm:px-6 gap-4 shadow-sm">
            <button @click="sidebarOpen = !sidebarOpen"
                class="lg:hidden p-1.5 rounded-md text-slate-500 hover:bg-slate-100 transition-colors">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            <div class="flex-1">
                <h1 class="text-xs font-bold uppercase tracking-wider text-slate-500">
                    {{ $title ?? 'Dashboard' }}
                </h1>
            </div>

            <div class="text-xs text-slate-400 font-medium hidden sm:block">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </header>

        <!-- Page content -->
        <main class="flex-1 px-4 sm:px-6 py-6">
            @if (session('success'))
                <div
                    class="mb-5 flex items-center gap-3 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-xs font-semibold shadow-sm">
                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-emerald-600"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div
                    class="mb-5 flex items-center gap-3 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-xs font-semibold shadow-sm">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-red-600"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <footer class="border-t border-slate-200/80 px-6 py-3.5 text-center text-[11px] text-slate-400 bg-white">
            bangunrumah.biz.id &copy; {{ date('Y') }} — Sistem Manajemen Proyek Konstruksi
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide) {
                lucide.createIcons();
            }

            @if (session('success'))
                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: "{{ addslashes(session('success')) }}",
                        confirmButtonColor: '#059669',
                        confirmButtonText: 'OK',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'px-5 py-2.5 rounded-xl font-bold text-xs'
                        }
                    });
                }
            @endif

            @if (session('error'))
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: "{{ addslashes(session('error')) }}",
                        confirmButtonColor: '#e11d48',
                        confirmButtonText: 'OK',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'px-5 py-2.5 rounded-xl font-bold text-xs'
                        }
                    });
                }
            @endif

            @if ($errors->any())
                if (window.Swal) {
                    let errorList = [
                        @foreach ($errors->all() as $err)
                            "{{ addslashes($err) }}",
                        @endforeach
                    ];
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan Data',
                        html: '<div class="text-left text-xs text-slate-700 space-y-1.5 mt-2 bg-rose-50 p-3 rounded-xl border border-rose-200"><ul class="list-disc list-inside font-semibold space-y-1 text-rose-800">' +
                            errorList.map(msg => '<li>' + msg + '</li>').join('') +
                            '</ul></div>',
                        confirmButtonColor: '#e11d48',
                        confirmButtonText: 'Tutup & Perbaiki',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'px-5 py-2.5 rounded-xl font-bold text-xs'
                        }
                    });
                }
            @endif
        });

        // Global Form Interceptor for native confirm(...) to upgrade to SweetAlert2
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const onsubmitAttr = form.getAttribute('onsubmit');

            if (onsubmitAttr && onsubmitAttr.includes('confirm(')) {
                e.preventDefault();
                e.stopImmediatePropagation();

                let match = onsubmitAttr.match(/confirm\((['"])(.*?)\1\)/);
                let msg = match ? match[2] : 'Apakah Anda yakin ingin menghapus data ini?';

                form.removeAttribute('onsubmit');

                if (window.Swal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Konfirmasi Hapus Data',
                        html: `<div class="text-xs font-semibold text-slate-700 leading-relaxed mt-1">${msg}</div>`,
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Hapus Data',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#64748b',
                        customClass: {
                            popup: 'rounded-2xl shadow-2xl border border-slate-200 text-center p-6',
                            confirmButton: 'px-5 py-2.5 rounded-xl font-extrabold text-xs shadow-md shadow-rose-200 cursor-pointer',
                            cancelButton: 'px-5 py-2.5 rounded-xl font-bold text-xs cursor-pointer'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        } else {
                            form.setAttribute('onsubmit', onsubmitAttr);
                        }
                    });
                } else {
                    if (window.confirm(msg)) {
                        form.submit();
                    } else {
                        form.setAttribute('onsubmit', onsubmitAttr);
                    }
                }
            }
        }, true);
    </script>

    @stack('scripts')
</body>

</html>

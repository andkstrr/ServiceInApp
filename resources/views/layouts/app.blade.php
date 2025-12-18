<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>ServiceIn.</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.7.0/flowbite.min.css" rel="stylesheet" />
</head>

<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex h-16 items-center justify-between">

                {{-- Left --}}
                <div class="flex items-center gap-6">
                    <a href="/" class="text-3xl font-semibold text-gray-800">
                        Service<span class="text-blue-600">In.</span>
                    </a>

                    @auth
                        <div class="hidden md:flex items-center gap-1 text-sm">
                            <a href="{{ route('categories.index') }}"
                                class="px-3 py-2 rounded-lg
                               {{ request()->routeIs('categories.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-600 hover:bg-gray-100' }}">
                                Kategori
                            </a>

                            <a href="{{ route('vehicles.index') }}"
                                class="px-3 py-2 rounded-lg
                               {{ request()->routeIs('vehicles.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-600 hover:bg-gray-100' }}">
                                Kendaraan
                            </a>
                        </div>
                    @endauth
                </div>

                {{-- Right --}}
                <div class="flex items-center gap-3">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                class="rounded-lg bg-red-500 px-4 py-2 text-sm font-medium text-white
                                       hover:bg-red-600 transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white
                                  hover:bg-blue-700 transition">
                            Login
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl mx-auto w-full px-4 py-6">

        {{-- Alerts --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Content --}}
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-gray-100 bg-white">
        <div class="max-w-7xl mx-auto px-4 py-4 text-center text-xs text-gray-500">
            © 2025 Bengkel App — <a href="https://linkedin.com/in/andkstrr" class="underline">@andkstrr</a>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.7.0/flowbite.min.js"></script>
</body>

</html>

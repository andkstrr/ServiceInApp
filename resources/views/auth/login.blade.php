@extends('layouts.app')

@section('content')
    <div class="min-h-[70vh] flex items-center justify-center px-4">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h2 class="text-xl font-semibold text-gray-800">
                    Login Admin
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Masuk untuk mengelola data kendaraan
                </p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Email 
                    </label>
                    <input type="email" name="email" required placeholder="admin@example.com"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none" />
                </div>

                {{-- Password --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Password
                    </label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none" />
                </div>

                {{-- Action --}}
                <button type="submit"
                    class="w-full rounded-lg bg-blue-600 py-2.5 text-sm font-medium text-white
                       hover:bg-blue-700 transition">
                    Login
                </button>
            </form>

        </div>
    </div>
@endsection

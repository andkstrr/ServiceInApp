@extends('layouts.app')

@section('content')
    <div class="min-h-[70vh] flex items-center justify-center px-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h2 class="text-xl font-semibold text-gray-800">
                    Cek Status Service Kendaraan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Masukkan kode service untuk melihat detail kendaraan
                </p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('tracking.lookup') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Service Code
                    </label>
                    <input name="service_code" type="text" placeholder="Contoh: ASNSMA37"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none" />
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-blue-600 py-2.5 text-sm font-medium text-white
                       hover:bg-blue-700 transition duration-200">
                    Cek Status
                </button>
            </form>

            {{-- Error Message --}}
            @if (session('error') || isset($error))
                <div class="mt-5 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-600">
                    {{ session('error') ?? $error }}
                </div>
            @endif

            {{-- Result --}}
            @isset($vehicle)
                @if (!empty($vehicle))
                    <div class="mt-6 border-t border-gray-100 pt-5 space-y-3">
                        <h3 class="text-sm font-semibold text-gray-700">
                            Detail Kendaraan
                        </h3>

                        <div class="grid grid-cols-2 gap-y-2 text-sm">
                            <span class="text-gray-500">Pemilik</span>
                            <span class="font-medium text-gray-800">{{ $vehicle->owner_name ?? '-' }}</span>

                            <span class="text-gray-500">Nopol Kendaraan</span>
                            <span class="font-medium text-gray-800">{{ $vehicle->plate_number ?? '-' }}</span>

                            <span class="text-gray-500">Kategori</span>
                            <span class="font-medium text-gray-800">
                                {{ $vehicle->category?->name ?? '-' }}
                            </span>

                            <span class="text-gray-500">Status</span>
                            <span class="font-medium text-gray-800">
                                {{ $vehicle->service_status ?? '-' }}
                            </span>

                            <span class="text-gray-500">Catatan</span>
                            <span class="font-medium text-gray-800">
                                {{ $vehicle->mechanic_note ?? '-' }}
                            </span>
                        </div>

                        @if ($vehicle->vehicle_photo)
                            <div class="mt-3 rounded-lg bg-gray-50 p-3 text-sm text-gray-700">
                                <img src="{{ asset('storage/' . $vehicle->vehicle_photo) }}"
                                    class="h-auto w-auto rounded-lg object-cover border">
                            </div>
                        @else
                            <div class="mt-3 rounded-lg bg-gray-50 p-3 text-sm text-gray-700">
                                <div
                                    class="h-50 w-25 rounded-lg bg-gray-200 flex items-center justify-center text-xs text-gray-400">
                                    No Image
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="mt-6 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-600">
                        Data tidak ditemukan
                    </div>
                @endif
            @endisset

        </div>
    </div>
@endsection

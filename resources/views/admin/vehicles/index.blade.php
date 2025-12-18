@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">
                    List Kendaraan
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Kendaraan sedang diperbaiki
                </p>
            </div>

            <a href="{{ route('vehicles.create') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white
                  hover:bg-blue-700 transition">
                + Tambah Kendaraan
            </a>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-6 py-4 text-center"></th>
                            <th class="px-6 py-4 text-center">Pemilik</th>
                            <th class="px-6 py-4 text-center">Nopol</th>
                            <th class="px-6 py-4 text-center">Kategori</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-center">Service Code</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @if ($vehicles->isEmpty())
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    Belum ada data kendaraan
                                </td>
                            </tr>
                        @else
                            @foreach ($vehicles as $vehicle)
                                <tr class="hover:bg-gray-50 transition">

                                    {{-- Photo --}}
                                    <td class="px-6 py-4">
                                        @if ($vehicle->vehicle_photo)
                                            <img src="{{ asset('storage/' . $vehicle->vehicle_photo) }}"
                                                class="h-14 w-14 rounded-lg object-cover border">
                                        @else
                                            <div
                                                class="h-14 w-14 rounded-lg bg-gray-200 flex items-center justify-center text-xs text-gray-400">
                                                Tidak ada gambar
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-800 text-center">
                                        {{ $vehicle->owner_name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 text-center">
                                        {{ $vehicle->plate_number }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 text-center">
                                        {{ $vehicle->category?->name ?? '-' }}
                                    </td>

                                    {{-- Status Badge --}}
                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $statusColors = [
                                                'diproses' => 'yellow',
                                                'menunggu_sparepart' => 'orange',
                                                'selesai' => 'green',
                                                'diambil' => 'blue',
                                            ];
                                            $color = $statusColors[$vehicle->service_status] ?? 'gray';
                                        @endphp

                                        <span
                                            class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                                        bg-{{ $color }}-100 text-{{ $color }}-800">
                                            {{ ucfirst(str_replace('_', ' ', $vehicle->service_status)) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 font-mono text-xs text-gray-600 text-center">
                                        {{ $vehicle->service_code }}
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('vehicles.edit', $vehicle) }}"
                                                class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-200">
                                                Edit
                                            </a>

                                            <button data-modal-target="vehicle-modal-{{ $vehicle->id }}"
                                                data-modal-toggle="vehicle-modal-{{ $vehicle->id }}"
                                                class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700">
                                                Detail
                                            </button>

                                            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST"
                                                onsubmit="return confirm('Hapus kendaraan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    class="rounded-lg bg-red-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-600">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Modal --}}
                                <div id="vehicle-modal-{{ $vehicle->id }}" tabindex="-1"
                                    class="hidden fixed inset-0 z-50 bg-black/10 flex items-center justify-center px-4">
                                    <div class="bg-white rounded-2xl shadow-lg max-w-4xl w-full overflow-hidden">

                                        <div class="grid md:grid-cols-2">
                                            {{-- Image --}}
                                            <div class="bg-gray-100 p-6 flex items-center justify-center">
                                                @if ($vehicle->vehicle_photo)
                                                    <img src="{{ asset('storage/' . $vehicle->vehicle_photo) }}"
                                                        class="max-h-80 rounded-lg object-cover">
                                                @else
                                                    <span class="text-gray-400">No Image</span>
                                                @endif
                                            </div>

                                            {{-- Detail --}}
                                            <div class="p-6">
                                                <div class="flex justify-between mb-4">
                                                    <h3 class="text-lg font-semibold text-gray-800">
                                                        Detail Kendaraan
                                                    </h3>
                                                    <button data-modal-hide="vehicle-modal-{{ $vehicle->id }}"
                                                        class="text-gray-400 hover:text-gray-600">✕</button>
                                                </div>

                                                <div class="space-y-3 text-sm">
                                                    @foreach ([
                                                                'Pemilik' => $vehicle->owner_name,
                                                                'Nopol Kendaraan' => $vehicle->plate_number,
                                                                'Kategori' => $vehicle->category?->name,
                                                                'Service Code' => $vehicle->service_code,
                                                                'Status' => $vehicle->service_status,
                                                                'Keluhan' => $vehicle->complaint,
                                                                'Catatan' => $vehicle->mechanic_note,
                                                            ] as $label => $value)
                                                        <div>
                                                            <div class="text-xs text-gray-500">{{ $label }}</div>
                                                            <div class="font-medium text-gray-800">{{ $value ?: '-' }}
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="mt-6 flex gap-2">
                                                    <a href="{{ route('vehicles.edit', $vehicle) }}"
                                                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST"
                                                        onsubmit="return confirm('Hapus kendaraan ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            class="rounded-lg bg-red-500 px-4 py-2 text-sm text-white hover:bg-red-600">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

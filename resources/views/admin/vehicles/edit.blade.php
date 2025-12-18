@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto px-4">
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-800">
                Edit Data Kendaraan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui data & status kendaraan
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <form method="POST" action="{{ route('vehicles.update', $vehicle) }}" enctype="multipart/form-data"
                class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Owner Name --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Pemilik
                    </label>
                    <input name="owner_name" type="text" required value="{{ $vehicle->owner_name }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none" />
                </div>

                {{-- Plate Number --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Nopol Kendaraan
                    </label>
                    <input name="plate_number" type="text" required value="{{ $vehicle->plate_number }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none" />
                </div>

                {{-- Category --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Kategori
                    </label>
                    <select name="vehicle_category_id"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($vehicle->vehicle_categoryegory_id == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Complaint --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Keluhan
                    </label>
                    <textarea name="complaint" rows="3" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none">{{ $vehicle->complaint }}</textarea>
                </div>

                {{-- Service Status --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Service 
                    </label>

                    <div class="mb-2 text-sm">
                        <span class="text-gray-500">Current:</span>
                        <span class="font-medium text-gray-800">
                            {{ ucfirst(str_replace('_', ' ', $vehicle->service_status)) }}
                        </span>
                    </div>

                    <select name="service_status"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none">
                        @foreach (['menunggu', 'diproses', 'menunggu_sparepart', 'selesai', 'diambil'] as $status)
                            <option value="{{ $status }}" @selected($vehicle->service_status === $status)>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Mechanic Note --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Catatan
                    </label>
                    <textarea name="mechanic_note" rows="3"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none">{{ $vehicle->mechanic_note }}</textarea>
                </div>

                {{-- Vehicle Photo --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Ganti Foto Kendaraan <span class="text-gray-400">(opsional)</span>
                    </label>

                    @if ($vehicle->vehicle_photo)
                        <img src="{{ asset('storage/' . $vehicle->vehicle_photo) }}"
                            class="mb-3 h-24 w-24 rounded-lg object-cover border">
                    @endif

                    <input type="file" name="vehicle_photo"
                        class="block w-full text-sm text-gray-600
                           file:mr-4 file:rounded-lg file:border-0
                           file:bg-blue-50 file:px-4 file:py-2
                           file:text-blue-700 hover:file:bg-blue-100" />
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100">
                    <a href="{{ route('vehicles.index') }}"
                        class="rounded-lg px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white
                           hover:bg-blue-700 transition">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection

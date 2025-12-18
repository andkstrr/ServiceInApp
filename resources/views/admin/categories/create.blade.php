@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-4">
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-800">
                Buat Kategori
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Tambahkan kategori kendaraan untuk pengecekan servis
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-5" enctype="multipart/form-data">
                @csrf

                {{-- Category Name --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Nama
                    </label>
                    <input name="name" type="text" required placeholder="Motor, Mobil, Truk"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none" />
                </div>

                {{-- Description --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Deskripsi
                    </label>
                    <textarea name="description" rows="3" placeholder="Deskripsi Opsional untuk Kategori ini"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none"></textarea>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100">
                    <a href="{{ route('categories.index') }}"
                        class="rounded-lg px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white
                           hover:bg-blue-700 transition">
                        Tambahkan
                    </button>
                </div>
            </form>

        </div>
    </div>
@endsection

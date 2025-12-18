@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto px-4">
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-800">
                Edit Kategori
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui data Kategori Kendaraan
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <form method="POST" action="{{ route('categories.update', $category) }}" enctype="multipart/form-data"
                class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Category Name --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Nama Kategori
                    </label>
                    <input name="name" type="text" required value="{{ $category->name }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none" />
                </div>

                {{-- Description --}}
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">
                        Deskripsi
                    </label>
                    <input name="description" type="text" required value="{{ $category->description }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm
                           focus:border-blue-500 focus:ring focus:ring-blue-100 outline-none" />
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
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection

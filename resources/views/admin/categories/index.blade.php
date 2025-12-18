@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">
                    Kategori Kendaraan
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola kategori kendaraan yang digunakan dalam pengecekan servis
                </p>
            </div>

            <a href="{{ route('categories.create') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white
                  hover:bg-blue-700 transition">
                + Tambah Kategori
            </a>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">Nama</th>
                        <th class="px-6 py-4 text-center">Deskripsi</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @if ($categories->isEmpty())
                        <tr>
                            <td colspan="2" class="px-6 py-10 text-center">
                                <div class="text-sm text-gray-500">
                                    Belum ada kategori yang tersedia.
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach ($categories as $category)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $category->name }}
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-center">
                                    {{ $category->description ?? '-' }}
                                </td>
                                {{-- Actions --}}
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('categories.edit', $category) }}"
                                            class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-200">
                                            Edit
                                        </a>

                                        <button data-modal-target="category-modal-{{ $category->id }}"
                                            data-modal-toggle="category-modal-{{ $category->id }}"
                                            class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700">
                                            Detail
                                        </button>


                                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                            onsubmit="return confirm('Hapus kategori ini?');">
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
                            
                            <!-- Modal -->
                            <div id="category-modal-{{ $category->id }}" tabindex="-1"
                                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-modal md:h-full">
                                <div class="relative p-4 w-full max-w-md h-full md:h-auto mx-auto mt-20">
                                    <div class="relative bg-white rounded-lg shadow">
                                        <div class="flex items-start justify-between p-4 border-b">
                                            <h3 class="text-lg font-semibold text-gray-900">
                                                Detail Kategori
                                            </h3>
                                            <button type="button"
                                                class="text-gray-400 bg-transparent hover:bg-gray-200 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center"
                                                data-modal-hide="category-modal-{{ $category->id }}">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd"
                                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="p-6 space-y-4">
                                            <div>
                                                <h4 class="text-sm text-gray-500">Nama</h4>
                                                <div class="mt-1 font-medium text-gray-800">{{ $category->name }}</div>
                                            </div>

                                            <div>
                                                <h4 class="text-sm text-gray-500">Deskripsi</h4>
                                                <div class="mt-1 text-sm text-gray-700">{{ $category->description ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-end p-4 space-x-2 border-t">
                                            <a href="{{ route('categories.edit', $category) }}">
                                                <button type="button"
                                                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                                    Edit
                                                </button>
                                            </a>

                                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                                onsubmit="return confirm('Hapus kategori ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center gap-2 rounded-lg bg-red-500 px-4 py-2 text-sm font-medium text-white hover:bg-red-600">
                                                    Hapus
                                                </button>
                                            </form>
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
@endsection

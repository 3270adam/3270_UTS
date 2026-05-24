@extends('layouts.admin')

@section('page_title', 'Manajemen Kategori')
@section('page_subtitle', 'Kelola kategori event yang tersedia.')

@section('content')
<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
    <form action="{{ route('admin.categories.index') }}" method="GET" class="flex gap-2">
        <input
            type="search"
            name="search"
            value="{{ $search }}"
            placeholder="Cari kategori..."
            class="px-4 py-3 border rounded-xl w-64 focus:outline-none focus:ring-2 focus:ring-indigo-500">

        <button type="submit"
            class="px-5 py-3 bg-slate-800 text-white rounded-xl hover:bg-slate-900">
            Cari
        </button>

        @if($search)
            <a href="{{ route('admin.categories.index') }}"
                class="px-5 py-3 bg-gray-200 rounded-xl hover:bg-gray-300">
                Reset
            </a>
        @endif
    </form>

    <a href="{{ route('admin.categories.create') }}"
        class="px-5 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-bold">
        + Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Nama Kategori</th>
                <th class="p-4">Jumlah Event</th>
                <th class="p-4">Created At</th>
                <th class="p-4">Updated At</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $category)
                <tr class="border-t">
                    <td class="p-4">{{ $category->id }}</td>

                    <td class="p-4">
                        <p class="font-bold">{{ $category->name }}</p>
                        <p class="text-sm text-gray-400">{{ $category->slug }}</p>
                    </td>

                    <td class="p-4">
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm">
                            {{ $category->events_count }} Event
                        </span>
                    </td>

                    <td class="p-4 text-sm text-gray-500">
                        {{ $category->created_at->format('d-m-Y H:i') }}
                    </td>

                    <td class="p-4 text-sm text-gray-500">
                        {{ $category->updated_at->format('d-m-Y H:i') }}
                    </td>

                    <td class="p-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                                class="px-3 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                                Edit
                            </a>

                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500">
                        Data kategori tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="p-4 border-t">
        {{ $categories->links() }}
    </div>
</div>
@endsection
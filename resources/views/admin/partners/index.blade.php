@extends('layouts.admin')

@section('page_title', 'Manajemen Partner')
@section('page_subtitle', 'Kelola daftar partner pendukung AmikomEventHub.')

@section('content')
<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
    <form action="{{ route('admin.partners.index') }}" method="GET" class="flex gap-2">
        <input
            type="search"
            name="search"
            value="{{ $search }}"
            placeholder="Cari partner..."
            class="px-4 py-3 border rounded-xl w-64 focus:outline-none focus:ring-2 focus:ring-indigo-500">

        <button type="submit"
            class="px-5 py-3 bg-slate-800 text-white rounded-xl hover:bg-slate-900">
            Cari
        </button>

        @if($search)
            <a href="{{ route('admin.partners.index') }}"
                class="px-5 py-3 bg-gray-200 rounded-xl hover:bg-gray-300">
                Reset
            </a>
        @endif
    </form>

    <a href="{{ route('admin.partners.create') }}"
        class="px-5 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 font-bold">
        + Tambah Partner
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Logo</th>
                <th class="p-4">Nama Partner</th>
                <th class="p-4">Logo URL / Path</th>
                <th class="p-4">Created At</th>
                <th class="p-4">Updated At</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($partners as $partner)
                @php
                    $logo = \Illuminate\Support\Str::startsWith($partner->logo_url, ['http://', 'https://'])
                        ? $partner->logo_url
                        : asset($partner->logo_url);
                @endphp

                <tr class="border-t">
                    <td class="p-4">{{ $partner->id }}</td>

                    <td class="p-4">
                        <img src="{{ $logo }}"
                            alt="{{ $partner->name }}"
                            class="w-14 h-14 object-contain border rounded-lg p-1">
                    </td>

                    <td class="p-4 font-bold">
                        {{ $partner->name }}
                    </td>

                    <td class="p-4 text-sm text-gray-500">
                        {{ $partner->logo_url }}
                    </td>

                    <td class="p-4 text-sm text-gray-500">
                        {{ $partner->created_at->format('d-m-Y H:i') }}
                    </td>

                    <td class="p-4 text-sm text-gray-500">
                        {{ $partner->updated_at->format('d-m-Y H:i') }}
                    </td>

                    <td class="p-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.partners.edit', $partner) }}"
                                class="px-3 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                                Edit
                            </a>

                            <form action="{{ route('admin.partners.destroy', $partner) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus partner ini?')">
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
                    <td colspan="7" class="p-8 text-center text-gray-500">
                        Data partner tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="p-4 border-t">
        {{ $partners->links() }}
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('page_title', 'Data Pengurus')
@section('page_subtitle', 'Kelola data pengurus')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-xl font-bold">
            Daftar Pengurus
        </h2>

        <a href="{{ route('admin.pengurus.create') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl font-semibold">
            + Tambah Pengurus
        </a>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full border-collapse">

            <thead>

                <tr class="bg-slate-100">

                    <th class="p-3">No</th>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Jabatan</th>
                    <th class="p-3 text-left">Deskripsi</th>
                    <th class="p-3 text-right">Gaji</th>
                    <th class="p-3 text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($pengurus as $item)

                <tr class="border-b">

                    <td class="p-3">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-3">
                        {{ $item->name }}
                    </td>

                    <td class="p-3">
                        {{ $item->jabatan->name }}
                    </td>

                    <td class="p-3">
                        {{ $item->description }}
                    </td>

                    <td class="p-3 text-right">
                        Rp {{ number_format($item->salary,0,',','.') }}
                    </td>

                    <td class="p-3">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('admin.pengurus.edit',$item) }}"
                                class="bg-yellow-400 text-white px-3 py-1 rounded-lg">

                                Edit

                            </a>

                            <form
                                action="{{ route('admin.pengurus.destroy',$item) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="bg-red-500 text-white px-3 py-1 rounded-lg">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6"
                        class="text-center p-5">

                        Belum ada data pengurus.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
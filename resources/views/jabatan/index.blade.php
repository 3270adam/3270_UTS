@extends('layouts.admin')

@section('page_title', 'Data Jabatan')
@section('page_subtitle', 'Kelola data jabatan pengurus')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-xl font-bold">
            Daftar Jabatan
        </h2>

        <a href="{{ route('admin.jabatan.create') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl font-semibold">
            + Tambah Jabatan
        </a>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full border-collapse">

            <thead>

                <tr class="bg-slate-100">

                    <th class="p-3 text-left">No</th>
                    <th class="p-3 text-left">Nama Jabatan</th>
                    <th class="p-3 text-left">Created By</th>
                    <th class="p-3 text-left">Updated By</th>
                    <th class="p-3 text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($jabatans as $jabatan)

                <tr class="border-b">

                    <td class="p-3">{{ $loop->iteration }}</td>

                    <td class="p-3">
                        {{ $jabatan->name }}
                    </td>

                    <td class="p-3">
                        {{ $jabatan->created_by }}
                    </td>

                    <td class="p-3">
                        {{ $jabatan->updated_by }}
                    </td>

                    <td class="p-3">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('admin.jabatan.edit',$jabatan) }}"
                                class="bg-yellow-400 px-3 py-1 rounded-lg text-white">
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.jabatan.destroy',$jabatan) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    class="bg-red-500 px-3 py-1 rounded-lg text-white">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5"
                        class="text-center p-6 text-slate-500">

                        Belum ada data jabatan.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
@extends('layouts.admin')

@section('page_title', 'Edit Kategori')
@section('page_subtitle', 'Perbarui nama kategori event.')

@section('content')
<div class="max-w-xl bg-white p-8 rounded-2xl shadow-sm">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label for="name" class="block mb-2 font-bold">
                Nama Kategori
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $category->name) }}"
                class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
                required>

            @error('name')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}"
                class="px-5 py-3 bg-gray-200 rounded-xl hover:bg-gray-300">
                Batal
            </a>

            <button type="submit"
                class="px-5 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
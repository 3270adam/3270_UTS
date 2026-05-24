@extends('layouts.admin')

@section('page_title', 'Edit Partner')
@section('page_subtitle', 'Perbarui data partner.')

@section('content')
<div class="max-w-xl bg-white p-8 rounded-2xl shadow-sm">
    <form action="{{ route('admin.partners.update', $partner) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label for="name" class="block mb-2 font-bold">
                Nama Partner
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $partner->name) }}"
                class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
                required>

            @error('name')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="logo_url" class="block mb-2 font-bold">
                Logo URL / Path
            </label>

            <input
                type="text"
                id="logo_url"
                name="logo_url"
                value="{{ old('logo_url', $partner->logo_url) }}"
                class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
                required>

            @error('logo_url')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.partners.index') }}"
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
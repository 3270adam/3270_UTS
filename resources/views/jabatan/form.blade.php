<div class="space-y-6">

    <div>

        <label class="block mb-2 font-semibold">

            Nama Jabatan

        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name',$jabatan->name ?? '') }}"

            class="w-full border rounded-xl p-3">

        @error('name')

        <p class="text-red-500 text-sm mt-1">

            {{ $message }}

        </p>

        @enderror

    </div>

    <div class="flex gap-3">

        <button
            type="submit"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

            Simpan

        </button>

        <a href="{{ route('admin.jabatan.index') }}"
            class="bg-slate-300 hover:bg-slate-400 px-6 py-3 rounded-xl">

            Kembali

        </a>

    </div>

</div>
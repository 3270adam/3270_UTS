<div class="space-y-5">

    <div>

        <label class="block mb-2 font-semibold">
            Jabatan
        </label>

        <select
            name="jabatan_id"
            class="w-full border rounded-xl p-3">

            <option value="">
                -- Pilih Jabatan --
            </option>

            @foreach($jabatans as $jabatan)

            <option
                value="{{ $jabatan->id }}"
                {{ old('jabatan_id',$pengurus->jabatan_id ?? '') == $jabatan->id ? 'selected' : '' }}>

                {{ $jabatan->name }}

            </option>

            @endforeach

        </select>

        @error('jabatan_id')

        <p class="text-red-500 text-sm mt-1">

            {{ $message }}

        </p>

        @enderror

    </div>

    <div>

        <label class="block mb-2 font-semibold">

            Nama Pengurus

        </label>

        <input
            type="text"
            name="name"
            value="{{ old('name',$pengurus->name ?? '') }}"
            class="w-full border rounded-xl p-3">

        @error('name')

        <p class="text-red-500 text-sm">

            {{ $message }}

        </p>

        @enderror

    </div>

    <div>

        <label class="block mb-2 font-semibold">

            Deskripsi

        </label>

        <textarea
            name="description"
            rows="4"
            class="w-full border rounded-xl p-3">{{ old('description',$pengurus->description ?? '') }}</textarea>

        @error('description')

        <p class="text-red-500 text-sm">

            {{ $message }}

        </p>

        @enderror

    </div>

    <div>

        <label class="block mb-2 font-semibold">

            Gaji

        </label>

        <input
            type="number"
            name="salary"
            value="{{ old('salary',$pengurus->salary ?? '') }}"
            class="w-full border rounded-xl p-3">

        @error('salary')

        <p class="text-red-500 text-sm">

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

        <a
            href="{{ route('admin.pengurus.index') }}"
            class="bg-slate-300 hover:bg-slate-400 px-6 py-3 rounded-xl">

            Kembali

        </a>

    </div>

</div>
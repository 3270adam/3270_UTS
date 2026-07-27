@extends('layouts.app')

@section('title', 'Beri Ulasan')

@section('content')

<main class="max-w-3xl mx-auto py-16 px-6">

    <div class="bg-white rounded-3xl shadow-lg p-10">

        <h1 class="text-3xl font-black mb-2">
            Beri Penilaian
        </h1>

        <p class="text-slate-500 mb-10">
            Bagikan pengalamanmu mengikuti event ini.
        </p>

        <div class="mb-8">

            <h2 class="font-bold text-xl">
                {{ $transaction->event->title }}
            </h2>

            <p class="text-slate-500">
                {{ $transaction->event->date->format('d F Y') }}
            </p>

        </div>

        <form
            action="{{ route('review.store',$transaction) }}"
            method="POST">

            @csrf

            {{-- Rating --}}

            <div class="mb-8">

                <label class="font-bold block mb-4">

                    Rating

                </label>

                <div class="flex flex-row-reverse justify-end gap-2">

                    @for($i=5;$i>=1;$i--)

                    <input
                        type="radio"
                        id="star{{ $i }}"
                        name="rating"
                        value="{{ $i }}"
                        class="hidden peer">

                    <label
                        for="star{{ $i }}"
                        class="text-5xl cursor-pointer text-gray-300 hover:text-yellow-400 transition">

                        ★

                    </label>

                    @endfor

                </div>

                @error('rating')

                <p class="text-red-600 mt-2">

                    {{ $message }}

                </p>

                @enderror

            </div>

            {{-- Review --}}

            <div>

                <label class="font-bold block mb-4">

                    Ceritakan pengalamanmu

                </label>

                <textarea
                    name="review"
                    rows="6"
                    class="w-full border rounded-2xl p-5"
                    placeholder="Bagaimana pengalaman mengikuti event ini?">{{ old('review') }}</textarea>

                @error('review')

                <p class="text-red-600 mt-2">

                    {{ $message }}

                </p>

                @enderror

            </div>

            <button
                class="mt-8 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-2xl font-bold">

                Kirim Review

            </button>

        </form>

    </div>

</main>

@endsection
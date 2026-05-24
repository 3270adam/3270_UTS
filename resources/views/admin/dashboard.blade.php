@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">
Dashboard Admin
</h1>


<!-- CARD SECTION -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-indigo-600">
        <p class="text-gray-500">
            Total Event
        </p>

        <h2 class="text-2xl font-bold">
            12
        </h2>
    </div>


    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-green-500">
        <p class="text-gray-500">
            Tiket Terjual
        </p>

        <h2 class="text-2xl font-bold">
            540
        </h2>
    </div>


    <div class="bg-white shadow rounded-xl p-6 border-l-4 border-yellow-500">
        <p class="text-gray-500">
            Pendapatan
        </p>

        <h2 class="text-2xl font-bold">
            Rp 8.200.000
        </h2>
    </div>

</div>


<!-- TABLE -->
<div class="bg-white shadow rounded-xl">

    <div class="p-4 border-b font-semibold">
        Transaksi Terbaru
    </div>


    <table class="w-full text-left">

        <thead class="bg-gray-50">

            <tr>

                <th class="p-4">
                    Nama
                </th>

                <th class="p-4">
                    Event
                </th>

                <th class="p-4">
                    Status
                </th>

            </tr>

        </thead>


        <tbody>

            <tr class="border-t">

                <td class="p-4">
                    Andi
                </td>

                <td class="p-4">
                    Workshop Laravel
                </td>

                <td class="p-4">

                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">
                        Success
                    </span>

                </td>

            </tr>


            <tr class="border-t">

                <td class="p-4">
                    Sinta
                </td>

                <td class="p-4">
                    Seminar AI
                </td>

                <td class="p-4">

                    <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">
                        Pending
                    </span>

                </td>

            </tr>

        </tbody>

    </table>

</div>

@endsection
@extends('layouts.app')

@section('content')

<div class="max-w-xl mx-auto py-20 text-center">

    <h1 class="text-3xl font-bold mb-8">
        Pembayaran Midtrans
    </h1>

    <button id="pay-button"
        class="px-8 py-4 bg-indigo-600 text-white rounded-xl">
        Bayar Sekarang
    </button>

</div>

<script
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script>
    document.getElementById('pay-button').onclick = function() {

        snap.pay('{{ $transaction->snap_token }}', {

            onSuccess: function(result) {

                window.location.href =
                    "{{ route('ticket.show', $transaction->id) }}";

            },

            onPending: function(result) {

                alert('Pembayaran Pending');

            },

            onError: function(result) {

                alert('Pembayaran Gagal');

            }

        });

    };
</script>
@endsection
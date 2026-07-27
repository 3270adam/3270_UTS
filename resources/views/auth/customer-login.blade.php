<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Customer - AmikomEventHub</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Plus Jakarta Sans',sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-3xl shadow-xl p-10 w-full max-w-md">

        <div class="text-center mb-8">

            <h1 class="text-3xl font-bold">
                Selamat Datang
            </h1>

            <p class="text-gray-500 mt-2">
                Login untuk memesan tiket event
            </p>

        </div>

        @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-4">
            {{ session('error') }}
        </div>
        @endif

        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-xl mb-4">
            {{ session('success') }}
        </div>
        @endif

        <a href="{{ route('google.login') }}"
            class="flex items-center justify-center gap-3 w-full border rounded-xl px-5 py-4 hover:bg-gray-100 transition">

            <img
                src="https://developers.google.com/identity/images/g-logo.png"
                class="w-6 h-6">

            <span class="font-semibold">
                Continue with Google
            </span>

        </a>

    </div>

</body>

</html>
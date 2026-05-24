<!DOCTYPE html>
<html>
<head>
    <title>User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<nav class="bg-blue-600 p-4 text-white">
    <a href="/" class="mr-4">Home</a>
    <a href="/event/1" class="mr-4">Event</a>
    <a href="/checkout" class="mr-4">Checkout</a>
    <a href="/my-ticket">Ticket</a>
</nav>

<div class="p-6">
    @yield('content')
</div>

</body>
</html>
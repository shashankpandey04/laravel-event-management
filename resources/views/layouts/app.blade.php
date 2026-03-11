<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title','Eventify')</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="bg-gray-50 min-h-screen flex flex-col text-gray-900">

<x-navbar />

<main class="grow max-w-7xl mx-auto w-full px-4">

@if(session('success'))
<div class="mb-4 p-4 rounded-lg bg-green-800 text-green-100">
{{ session('success') }}
</div>
@endif

<div class="pt-24">
@yield('content')
</div>

</main>

<footer class="bg-white mt-12 border-t border-gray-200">

<div class="max-w-7xl mx-auto px-6 py-16 grid gap-12 md:grid-cols-5">

<div class="md:col-span-2">

<h3 class="text-gray-900 text-2xl font-bold mb-4">Eventify</h3>

<p class="text-sm leading-relaxed mb-6 text-gray-600">
Event management made simple. Create events, manage attendance, issue certificates and track engagement - all in one platform.
</p>

<div class="flex gap-4 mt-2 text-gray-700">
<a href="https://github.com/shashankpandey04/eventify" target="_blank"><i class="fa-brands fa-github fa-xl"></i></a>
<a href="mailto:support@eventify.com"><i class="fa-solid fa-envelope fa-xl"></i></a>
</div>

</div>

</div>

<div class="border-t border-gray-200">

<div class="max-w-7xl mx-auto px-6 py-6 flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">

<p>© {{ date('Y') }} Eventify. All rights reserved.</p>

<p class="mt-3 md:mt-0">
Built with Laravel ❤️
</p>

</div>

</div>

</footer>

<script>
window.addEventListener("scroll", () => {
const nav = document.querySelector("nav");

if (window.scrollY > 10) {
nav.classList.add("shadow-xl");
} else {
nav.classList.remove("shadow-xl");
}
});
</script>

</body>
</html>
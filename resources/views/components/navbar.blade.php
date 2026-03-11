<div class="fixed top-6 left-1/2 -translate-x-1/2 z-50 w-full flex justify-center px-4">

<nav class="flex items-center gap-4 px-5 py-3 w-full max-w-4xl bg-white/80 backdrop-blur-sm border border-gray-200 shadow rounded-3xl transform transition duration-300 hover:scale-[1.01]">

	<a href="/" class="flex items-center gap-3">
		<span class="flex w-9 h-9 rounded-lg bg-white items-center justify-center border border-gray-200 shadow-sm">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12h18M12 3v18"/></svg>
		</span>
		<span class="font-extrabold tracking-tight text-gray-900">Eventify</span>
	</a>

	<div class="w-px h-6 bg-gray-200"></div>

	<ul class="flex items-center gap-2 text-sm text-gray-700">
		<li><a href="/" class="px-3 py-1.5 rounded-lg transition hover:bg-gray-100">Home</a></li>
		<li><a href="/events" class="px-3 py-1.5 rounded-lg transition hover:bg-gray-100">Events</a></li>
		<li><a href="/about" class="px-3 py-1.5 rounded-lg transition hover:bg-gray-100">About</a></li>
	</ul>

	<div class="flex-1"></div>

	<div class="flex items-center gap-3">

		@guest

		<a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-black transition">Login</a>

		@if (Route::has('register'))
		<a href="{{ route('register') }}" class="px-3 py-2 rounded-lg text-sm text-gray-700 hover:underline">Register</a>
		@endif

		@endguest

		@auth
		<div class="flex items-center gap-3">
            <!-- /dashboard -->

			<a href="/dashboard" class="px-3 py-2 rounded-lg text-sm text-gray-700 hover:underline">Dashboard</a>

			<div class="px-3 py-2 rounded-lg bg-gray-100 border border-gray-200 text-sm text-gray-900">{{ auth()->user()->name }}</div>

			<form method="POST" action="{{ route('logout') }}">
				@csrf
				<button type="submit" class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition">Logout</button>
			</form>
		</div>

		@endauth

	</div>

</nav>

</div>
@extends('layouts.app')

@section('title','Login')

@section('content')

<div class="flex justify-center items-center min-h-[70vh]">

<div class="w-full max-w-md">

<div class="rounded-2xl border border-gray-200 bg-white/70 backdrop-blur-xl shadow-sm p-8">

<h2 class="text-2xl font-semibold text-gray-900 mb-6">
Login to Eventify
</h2>

<form method="POST" action="{{ route('login') }}" class="space-y-4">
@csrf

<div>
<label class="text-sm text-gray-600">Email</label>
<input
type="email"
name="email"
required
class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none"
>
</div>

<div>
<label class="text-sm text-gray-600">Password</label>
<input
type="password"
name="password"
required
class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none"
>
</div>

<button
class="w-full mt-4 px-6 py-3 rounded-xl bg-gray-900 text-white font-medium hover:bg-black transition">
Login
</button>

</form>

<p class="text-sm text-gray-500 mt-6 text-center">
Don't have an account?
<a href="/register" class="text-indigo-600 hover:underline">
Create one
</a>
</p>

</div>

</div>

</div>

@endsection
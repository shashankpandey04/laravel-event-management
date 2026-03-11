@extends('layouts.app')

@section('title', $event->title)

@section('content')

<div class="max-w-3xl mx-auto">
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-900">{{ $event->title }}</h1>
        <p class="text-sm text-gray-700 mt-2">{{ $event->description }}</p>

        <div class="mt-4 text-sm text-gray-600">
            {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y H:i') }} · {{ $event->location }}
        </div>

        <div class="mt-6">
            @auth
                <form method="POST" action="{{ route('events.register', $event) }}">
                    @csrf
                    <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white">Register</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-900 border border-gray-200">Login to register</a>
            @endauth
        </div>
    </div>
</div>

@endsection

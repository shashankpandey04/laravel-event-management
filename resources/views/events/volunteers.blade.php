@extends('layouts.app')

@section('title','Volunteers for '.$event->title)

@section('content')

<div class="max-w-3xl mx-auto">
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-semibold text-gray-900">Volunteers — {{ $event->title }}</h2>

        <div class="mt-4">
            @forelse($volunteers as $v)
            <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 mb-2">
                <div class="text-gray-900">{{ $v->user->name }} <span class="text-sm text-gray-600">({{ $v->user->email }})</span></div>
                <form method="POST" action="{{ route('events.volunteers.remove', [$event, $v->user->id]) }}">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-1 rounded bg-red-600 text-white">Remove</button>
                </form>
            </div>
            @empty
            <p class="text-gray-600">No volunteers yet.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection

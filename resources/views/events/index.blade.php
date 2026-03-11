@extends('layouts.app')

@section('title','Events')

@section('content')

<div class="grid gap-6 md:grid-cols-3">
    @forelse($events as $event)
    <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
        <h3 class="text-lg font-semibold text-gray-900">{{ $event->title }}</h3>
        <p class="text-sm text-gray-700 mt-2">{{ Str::limit($event->description, 120) }}</p>

        <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
            <div>
                {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }} · {{ $event->location }}
            </div>
            <a href="{{ route('events.show', $event->id) }}" class="px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm">View</a>
        </div>
    </div>
    @empty
    <p>No events yet.</p>
    @endforelse
</div>

<div class="mt-6">
    {{ $events->links() }}
</div>

@endsection

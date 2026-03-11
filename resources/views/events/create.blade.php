@extends('layouts.app')

@section('title', isset($event) ? 'Edit Event' : 'Create Event')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-semibold text-gray-900">{{ isset($event) ? 'Edit Event' : 'Create Event' }}</h2>

        <form method="POST" action="{{ isset($event) ? route('events.update', $event) : route('events.store') }}" class="space-y-4 mt-4">
            @csrf
            @if(isset($event))
                @method('PUT')
            @endif

            <div>
                <label class="text-sm text-gray-700">Title</label>
                <input name="title" value="{{ old('title', $event->title ?? '') }}" required class="mt-1 w-full px-4 py-2 rounded-xl bg-white border border-gray-300 text-gray-900" />
            </div>

            <div>
                <label class="text-sm text-gray-700">Description</label>
                <textarea name="description" required class="mt-1 w-full px-4 py-2 rounded-xl bg-white border border-gray-300 text-gray-900">{{ old('description', $event->description ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-700">Location</label>
                    <input name="location" value="{{ old('location', $event->location ?? '') }}" required class="mt-1 w-full px-4 py-2 rounded-xl bg-white border border-gray-300 text-gray-900" />
                </div>
                <div>
                    <label class="text-sm text-gray-700">Event Date</label>
                    <input type="datetime-local" name="event_date" value="{{ old('event_date', isset($event) ? \Carbon\Carbon::parse($event->event_date)->format('Y-m-d\\TH:i') : '') }}" required class="mt-1 w-full px-4 py-2 rounded-xl bg-white border border-gray-300 text-gray-900" />
                </div>
            </div>

            <div class="flex gap-2">
                <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white">{{ isset($event) ? 'Save' : 'Create Event' }}</button>
                @if(isset($event))
                <form method="POST" action="{{ route('events.destroy', $event) }}">
                    @csrf
                    @method('DELETE')
                    <button class="px-4 py-2 rounded-lg bg-red-600 text-white">Delete</button>
                </form>
                @endif
            </div>
        </form>
    </div>
</div>

@endsection

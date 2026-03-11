@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="grid gap-6 md:grid-cols-2">

    <div>
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Events You Created</h3>
            <a href="{{ route('events.create') }}" class="px-3 py-2 rounded-lg bg-indigo-600 text-white">Create Event</a>
        </div>

        @forelse($createdEvents as $event)
        <div class="rounded-xl border border-gray-200 bg-white p-4 mb-3 shadow-sm">
            <div class="flex justify-between items-start gap-4">
                <div>
                    <div class="font-bold text-gray-900">{{ $event->title }}</div>
                    <div class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }} · {{ $event->location }}</div>
                    <div class="text-sm text-gray-500 mt-2">{{ Str::limit($event->description, 140) }}</div>
                </div>

                <div class="flex flex-col items-end gap-2">
                    <div class="flex gap-2">
                        <a href="{{ route('events.show', $event->id) }}" class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-sm">View</a>
                        <a href="{{ route('events.edit', $event) }}" class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-sm">Edit</a>
                        <a href="{{ route('events.volunteers', $event) }}" class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-sm">Volunteers</a>
                        <a href="{{ route('events.attendance', $event) }}" class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-sm">Attendance</a>
                    </div>
                    <form method="POST" action="{{ route('events.destroy', $event) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm text-red-600">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-600">You haven't created any events yet.</p>
        @endforelse
    </div>

    <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Registrations</h3>

        @forelse($registrations as $reg)
        <div class="rounded-xl border border-gray-200 bg-white p-4 mb-3 shadow-sm">
            <div class="flex gap-4 items-center">
                <div>
                    <div class="font-bold text-gray-900">{{ $reg->event->title }}</div>
                    <div class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($reg->event->event_date)->format('M d, Y') }}</div>

                    @if($reg->attendance)
                        <div class="mt-2 text-sm text-green-600">Checked in at {{ \Carbon\Carbon::parse($reg->attendance->checked_in_at)->format('M d, Y H:i') }} by {{ $reg->attendance->checkedBy?->name ?? 'Volunteer' }}</div>
                    @else
                        <div class="mt-2 text-sm text-yellow-600">Not checked in</div>
                    @endif
                </div>

                <div class="ml-auto text-right">
                    @php($scanUrl = route('attendance.scan', $reg->qr_token))
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($scanUrl) }}" alt="QR Ticket" class="w-36 h-36 rounded-lg bg-gray-50 mb-2" />

                    <div class="flex gap-2 justify-end">
                        <a href="{{ $scanUrl }}" target="_blank" class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-sm">Open</a>
                        <a href="https://api.qrserver.com/v1/create-qr-code/?size=500x500&data={{ urlencode($scanUrl) }}" download="ticket-{{ $reg->id }}.png" class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-sm">Download</a>
                        <button onclick="navigator.clipboard.writeText('{{ $scanUrl }}')" class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-sm">Copy</button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-600">You haven't registered for any events yet.</p>
        @endforelse
    </div>

</div>

@endsection

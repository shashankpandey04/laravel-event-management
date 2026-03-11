@extends('layouts.app')

@section('title','Attendance — '.$event->title)

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-semibold text-gray-900">Attendance — {{ $event->title }}</h2>

        <div class="mt-4">
            @forelse($attendances as $a)
            <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 mb-2">
                <div>
                    <div class="font-medium text-gray-900">{{ $a->registration->user->name }}</div>
                    <div class="text-sm text-gray-600">{{ $a->registration->user->email }}</div>
                </div>
                <div class="text-sm text-gray-600">Checked in at {{ \Carbon\Carbon::parse($a->checked_in_at)->format('M d, Y H:i') }} by {{ $a->checkedBy?->name ?? 'Volunteer' }}</div>
            </div>
            @empty
            <p class="text-gray-600">No check-ins yet.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection

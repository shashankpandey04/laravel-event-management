@extends('layouts.app')

@section('content')

<section class="relative pb-24">
    <div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
        <div>
            <h1 class="text-5xl lg:text-6xl font-semibold text-gray-900 leading-[1.1] tracking-tight">
                Run events
                <span class="text-indigo-600">smarter</span>
                - not harder.
            </h1>

            <p class="mt-6 text-lg text-gray-600 max-w-xl leading-relaxed">
                Eventify is an all-in-one event operations platform that helps you manage registrations, QR attendance, certificates, and analytics - all from one clean workspace.
            </p>

            <div class="mt-10 flex flex-wrap gap-4">
                @auth
                    <a href="/dashboard" class="px-6 py-3 rounded-xl bg-gray-900 text-white font-medium hover:bg-black transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="/register" class="px-6 py-3 rounded-xl bg-gray-900 text-white font-medium hover:bg-black transition">
                        Get Started Free
                    </a>
                @endauth

                <a href="/#features" class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                    Learn More
                </a>
            </div>

            <p class="mt-6 text-sm text-gray-400">
                No credit card required · Free forever plan
            </p>
        </div>

        <div>
            <div class="relative">
                <div class="rounded-2xl border border-gray-200 bg-white/60 backdrop-blur-xl shadow-sm p-3">
                    <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30" class="rounded-xl w-full h-auto">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-3xl font-semibold text-gray-900">Featured Events</h2>
            <a href="/events" class="text-sm text-gray-500 hover:text-black transition">View all →</a>
        </div>

        <div class="overflow-x-auto scroll-smooth no-scrollbar">
            <div class="flex gap-6 w-max">
                @forelse($upcomingEvents as $event)
                    <div class="shrink-0 w-80 group">
                        <div class="rounded-2xl border border-gray-200 bg-white/70 backdrop-blur-lg hover:bg-white transition overflow-hidden">
                            @if($event->banner)
                                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30" class="h-44 w-full object-cover">
                            @else
                                <div class="h-44 bg-gray-100"></div>
                            @endif

                            <div class="p-5">
                                <h3 class="font-semibold text-gray-900 text-lg group-hover:text-indigo-600 transition">
                                    {{ $event->name }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-2 line-clamp-2">
                                    {{ Str::limit($event->description, 90) }}
                                </p>

                                <div class="mt-4 space-y-1 text-sm text-gray-500">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-regular fa-calendar text-indigo-500"></i>
                                        {{ $event->date }}
                                    </div>

                                    @if($event->location)
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-location-dot text-indigo-500"></i>
                                            {{ $event->location }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-gray-400 text-sm py-10">
                        No upcoming events yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<section id="features" class="py-24">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl font-semibold text-gray-900">
                Everything you need to run modern events
            </h2>
            <p class="text-gray-500 mt-4">
                A complete event operations workspace designed for organizers and communities.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-14">
            <div class="feature-card">
                <i class="fa-solid fa-ticket feature-icon"></i>
                <h3>Event Management</h3>
                <p>Create and manage events from one clean dashboard.</p>
            </div>

            <div class="feature-card">
                <i class="fa-solid fa-qrcode feature-icon"></i>
                <h3>QR Attendance</h3>
                <p>Fast, contactless check-ins powered by QR verification.</p>
            </div>

            <div class="feature-card">
                <i class="fa-solid fa-chart-area feature-icon"></i>
                <h3>Analytics</h3>
                <p>Understand engagement with real-time insights.</p>
            </div>

            <div class="feature-card">
                <i class="fa-solid fa-certificate feature-icon"></i>
                <h3>Certificates</h3>
                <p>Automatically generate certificates for participants.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-24">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center">
            <h2 class="text-3xl font-semibold text-gray-900">How Eventify Works</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-10 mt-16">
            <div class="step">
                <div class="step-number">01</div>
                <h3>Create your event</h3>
                <p>Set up details, schedules, and registrations in minutes.</p>
            </div>

            <div class="step">
                <div class="step-number">02</div>
                <h3>Share & register</h3>
                <p>Participants sign up and receive secure QR access.</p>
            </div>

            <div class="step">
                <div class="step-number">03</div>
                <h3>Track everything live</h3>
                <p>Monitor attendance, analytics, and engagement in real time.</p>
            </div>
        </div>
    </div>
</section>

@endsection

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-white">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Welcome panel changes its message and actions based on the user's role. --}}
            <section class="relative overflow-hidden rounded-3xl border border-cyan-400/15 bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950 p-6 shadow-2xl shadow-black/20 sm:p-8">
                <div aria-hidden="true" class="absolute -right-10 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div aria-hidden="true" class="absolute -bottom-28 right-1/3 h-48 w-48 rounded-full bg-indigo-500/10 blur-3xl"></div>

                <div class="relative">
                    <span class="inline-flex items-center gap-2 rounded-full border border-cyan-300/15 bg-cyan-300/[0.06] px-3 py-1 text-xs font-semibold tracking-wide text-cyan-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-300"></span>
                        {{ auth()->user()->is_admin ? 'ADMIN WORKSPACE' : 'REQUESTER WORKSPACE' }}
                    </span>
                    <p class="mt-5 text-3xl font-bold tracking-tight text-white sm:text-4xl">Welcome, {{ auth()->user()->name }}</p>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-400">
                        {{ auth()->user()->is_admin ? 'Review incoming requests and keep every decision moving.' : 'Everything you need to create requests and follow their progress.' }}
                    </p>

                    {{-- Requesters can start a request; both roles can open their request list and profile. --}}
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('requests.index') }}" class="primary-button">
                            {{ auth()->user()->is_admin ? 'Review Requests' : 'View My Requests' }}
                        </a>
                        @if (! auth()->user()->is_admin)
                            <a href="{{ route('requests.index') }}#create-request" class="secondary-button">Create Request</a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="secondary-button">Edit Profile</a>
                    </div>
                </div>
            </section>

            {{-- These totals are calculated in the dashboard route for the current role. --}}
            <section aria-label="Request totals" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-400">Total requests</p>
                        <span class="h-2 w-2 rounded-full bg-blue-400 shadow-[0_0_12px_rgba(96,165,250,.8)]"></span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-white">{{ $counts['total'] }}</p>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-400">Pending</p>
                        <span class="h-2 w-2 rounded-full bg-amber-400 shadow-[0_0_12px_rgba(251,191,36,.8)]"></span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-amber-300">{{ $counts['pending'] }}</p>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-400">Approved</p>
                        <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,.8)]"></span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-emerald-300">{{ $counts['approved'] }}</p>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-400">Rejected</p>
                        <span class="h-2 w-2 rounded-full bg-rose-400 shadow-[0_0_12px_rgba(251,113,133,.8)]"></span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tracking-tight text-rose-300">{{ $counts['rejected'] }}</p>
                </div>
            </section>

            {{-- Show the five newest requests, with an empty state when none exist. --}}
            <section class="surface-card mt-6 overflow-hidden">
                <div class="flex items-center justify-between border-b border-white/[0.08] px-6 py-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Latest activity</p>
                        <h3 class="mt-1 text-lg font-semibold text-white">Recent Requests</h3>
                    </div>
                    <a href="{{ route('requests.index') }}" class="text-sm font-medium text-cyan-300 transition hover:text-cyan-200">
                        View all <span aria-hidden="true">→</span>
                    </a>
                </div>

                @if ($recentRequests->isEmpty())
                    <p class="px-6 py-10 text-center text-sm text-slate-500">No requests yet.</p>
                @else
                    <div class="divide-y divide-white/5">
                        @foreach ($recentRequests as $request)
                            <a href="{{ route('requests.show', $request) }}" class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-white/5">
                                <div>
                                    <p class="font-semibold text-white">{{ $request->item_name }}</p>
                                    @if (auth()->user()->is_admin)
                                        <p class="mt-1 text-sm text-slate-400">{{ $request->requester_name }}</p>
                                    @endif
                                </div>
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $request->status === 'approved' ? 'bg-green-400/15 text-green-300' : ($request->status === 'rejected' ? 'bg-red-400/15 text-red-300' : 'bg-amber-400/15 text-amber-300') }}">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>

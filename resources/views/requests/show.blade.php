<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-cyan-300">Request Details</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight text-white">{{ $serviceRequest->item_name }}</h2>
            </div>
            <a href="{{ route('requests.index') }}" class="secondary-button">Back to Requests</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Show one-time success feedback after an administrator updates the request. --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-400/20 bg-emerald-400/[0.08] px-4 py-3 text-sm font-medium text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <section class="surface-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-white/[0.08] px-6 py-5">
                <h3 class="text-lg font-semibold text-white">Request Information</h3>
                <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $serviceRequest->status === 'approved' ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200' : ($serviceRequest->status === 'rejected' ? 'border-rose-400/20 bg-rose-400/10 text-rose-200' : 'border-amber-400/20 bg-amber-400/10 text-amber-200') }}">
                    {{ ucfirst($serviceRequest->status) }}
                </span>
            </div>

            {{-- These values describe the submitted request and its requester. --}}
            <dl class="grid gap-6 px-6 py-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-slate-400">Item</dt>
                    <dd class="mt-1 font-semibold text-white">{{ $serviceRequest->item_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-400">Quantity</dt>
                    <dd class="mt-1 font-semibold text-white">{{ $serviceRequest->quantity }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-400">Requester</dt>
                    <dd class="mt-1 font-semibold text-white">{{ $serviceRequest->requester_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-400">Email</dt>
                    <dd class="mt-1 font-semibold text-white">{{ $serviceRequest->requester_email }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-400">Purpose</dt>
                    <dd class="mt-2 whitespace-pre-line rounded-xl border border-white/[0.06] bg-slate-950/70 p-4 leading-7 text-slate-300">
                        {{ $serviceRequest->purpose }}
                    </dd>
                </div>
            </dl>

            {{-- Only administrators can change status; the policy also enforces this server-side. --}}
            @if (auth()->user()->is_admin)
                <div class="border-t border-white/[0.08] px-6 py-6">
                    <h3 class="font-semibold text-white">Update Request Status</h3>
                    <form method="POST" action="{{ route('requests.updateStatus', $serviceRequest) }}" class="mt-4 flex flex-col gap-3 sm:flex-row">
                        @csrf
                        @method('PATCH')

                        <label for="status" class="sr-only">Status</label>
                        <select name="status" id="status" class="form-input sm:max-w-xs">
                            <option value="pending" @selected($serviceRequest->status === 'pending')>Pending</option>
                            <option value="approved" @selected($serviceRequest->status === 'approved')>Approved</option>
                            <option value="rejected" @selected($serviceRequest->status === 'rejected')>Rejected</option>
                        </select>
                        <button type="submit" class="primary-button">Update Status</button>
                    </form>

                    @error('status')
                        <p class="mt-2 text-sm text-rose-300">{{ $message }}</p>
                    @enderror
                </div>
            @endif
        </section>
    </div>
</x-app-layout>

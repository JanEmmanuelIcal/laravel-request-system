<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    /**
     * Show administrators every request and requesters only their own.
     */
    public function index(): View
    {
        $user = auth()->user();

        // The policy checks general access; this query applies the user's data scope.
        Gate::authorize('viewAny', ServiceRequest::class);

        if ($user->is_admin) {
            $requests = ServiceRequest::latest()->get();
        } else {
            $requests = ServiceRequest::where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('requests.index', compact('requests'));
    }

    /**
     * Show a request after its policy verifies ownership or administrator access.
     */
    public function show(ServiceRequest $serviceRequest): View
    {
        Gate::authorize('view', $serviceRequest);

        return view('requests.show', compact('serviceRequest'));
    }

    /**
     * Validate and save a new request using identity details from the signed-in user.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', ServiceRequest::class);

        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purpose' => ['required', 'string', 'max:2000'],
        ]);

        $user = auth()->user();

        // Do not accept ownership, requester identity, or initial status from the form.
        $serviceRequest = new ServiceRequest;

        $serviceRequest->user_id = $user->id;
        $serviceRequest->requester_name = $user->name;
        $serviceRequest->requester_email = $user->email;
        $serviceRequest->item_name = $validated['item_name'];
        $serviceRequest->quantity = $validated['quantity'];
        $serviceRequest->purpose = $validated['purpose'];
        $serviceRequest->status = 'pending';

        $serviceRequest->save();

        return redirect()
            ->route('requests.index')
            ->with('success', 'Request created successfully.');
    }

    /**
     * Allow authorized reviewers to set a request to one of the supported statuses.
     */
    public function updateStatus(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        Gate::authorize('updateStatus', $serviceRequest);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $serviceRequest->status = $validated['status'];
        $serviceRequest->save();

        return redirect()
            ->route('requests.show', $serviceRequest)
            ->with('success', 'Request status updated successfully.');
    }
}

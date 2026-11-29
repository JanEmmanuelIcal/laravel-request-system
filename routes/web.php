<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceRequestController;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Build dashboard totals for the signed-in role and show its latest requests.
Route::get('/dashboard', function () {
    $user = auth()->user();

    // Apply the role-based visibility rule once, then reuse it for every dashboard query.
    $visibleRequests = ServiceRequest::query();
    if (! $user->is_admin) {
        $visibleRequests->where('user_id', $user->id);
    }

    $counts = [
        'total' => (clone $visibleRequests)->count(),
        'pending' => (clone $visibleRequests)->where('status', 'pending')->count(),
        'approved' => (clone $visibleRequests)->where('status', 'approved')->count(),
        'rejected' => (clone $visibleRequests)->where('status', 'rejected')->count(),
    ];

    $recentRequests = (clone $visibleRequests)->latest()->take(5)->get();

    return view('dashboard', compact('counts', 'recentRequests'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile and request actions require an authenticated account.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/requests', [ServiceRequestController::class, 'index'])
        ->name('requests.index');

    Route::get('/requests/{serviceRequest}', [ServiceRequestController::class, 'show'])
        ->name('requests.show');

    Route::post('/requests', [ServiceRequestController::class, 'store'])
        ->name('requests.store');

    Route::patch('/requests/{serviceRequest}/status', [ServiceRequestController::class, 'updateStatus'])
        ->name('requests.updateStatus');
});

require __DIR__.'/auth.php';

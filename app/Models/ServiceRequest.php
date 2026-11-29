<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRequest extends Model
{
    // The database table uses a plural name different from Laravel's default model name.
    protected $table = 'requests';

    protected $fillable = [
        'requester_name',
        'requester_email',
        'item_name',
        'quantity',
        'purpose',
        'status',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    /**
     * Get the account associated with this request.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        // Each request belongs to the account that submitted it.
        return $this->belongsTo(User::class);
    }
}

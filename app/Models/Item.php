<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    public const STATUSES = ['available', 'in_use', 'borrowed', 'damaged', 'out_of_stock'];

    /**
     * SECURITY: user_id, attachment_path and attachment_name are NOT fillable.
     * They are set explicitly by the controller only.
     */
    protected $fillable = [
        'name',
        'category',
        'quantity',
        'location',
        'status',
        'description',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

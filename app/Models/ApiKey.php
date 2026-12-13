<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

class ApiKey extends Model
{
    protected $fillable = [
        'uuid',
        'user_id',
        'name',
        'key',
    ];

    protected $hidden = [
        'key',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Override]
    public function getRouteKeyName()
    {
        return 'uuid';
    }
}

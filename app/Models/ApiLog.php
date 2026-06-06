<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiLog extends Model
{
    protected $table = 'api_logs';

    protected $fillable = [
        'token_id',
        'endpoint',
        'method',
        'ip_address',
        'status_code',
    ];

    public function token(): BelongsTo
    {
        return $this->belongsTo(Tokens::class, 'token_id');
    }
}

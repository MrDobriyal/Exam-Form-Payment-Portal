<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['submission_id', 'provider', 'provider_payment_id', 'amount', 'status', 'meta'];
    protected $casts = ['meta' => 'array'];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}

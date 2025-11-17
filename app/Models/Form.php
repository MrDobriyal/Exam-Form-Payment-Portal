<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = ['title', 'description', 'fields', 'is_active','amount'];
    protected $casts = ['fields' => 'array', 'is_active' => 'boolean'];

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}

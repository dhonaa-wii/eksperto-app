<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $fillable = ['industry', 'tasks', 'location', 'description', 'scheduled_at', 'price'];

    protected function casts(): array
    {
        return ['tasks' => 'array', 'scheduled_at' => 'datetime', 'price' => 'decimal:2'];
    }
}

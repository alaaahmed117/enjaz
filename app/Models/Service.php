<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'base_fee',
    ];

    protected $casts = [
        'base_fee' => 'decimal:2',
    ];

    public function requests()
    {
        return $this->hasMany(Request::class);
    }
}
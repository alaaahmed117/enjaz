<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestPassport extends Model
{
    use HasFactory;

    protected $table = 'request_passport';

    protected $fillable = [
        'request_id',
        'full_name',
        'national_id',
        'notes',
    ];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }
}
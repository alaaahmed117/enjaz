<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestCertification extends Model
{
    use HasFactory;

    protected $table = 'request_certification';

    protected $fillable = [
        'request_id',
        'document_type',
        'issuer',
        'purpose',
        'copies',
        'document_file',
        'notes',
    ];

    protected $casts = [
        'copies' => 'integer',
    ];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }
}
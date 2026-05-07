<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestCivilRegistry extends Model
{
    use HasFactory;

    protected $table = 'request_civil_registry';

    protected $fillable = [
        'request_id',
        'husband_name',
        'husband_id',
        'wife_name',
        'wife_id',
        'marriage_date',
        'children_count',
        'contract_file',
        'notes',
    ];

    protected $casts = [
        'marriage_date' => 'date',
        'children_count' => 'integer',
    ];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }
}
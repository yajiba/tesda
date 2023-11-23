<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestedDocument extends Model
{
    use HasFactory;
    protected $table = 'requested_documents';
    protected $fillable = [
        'doc_type',
        'purpose',
        'user_id'
    ];
}

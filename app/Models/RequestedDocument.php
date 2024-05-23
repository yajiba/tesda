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
        'date_claim',
        'status', //1=pending, 0=disapproved, 2=approved, 3=cancelled
        'user_id'
    ];
}

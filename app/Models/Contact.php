<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    // الأعمدة المسموح إدخالها مباشرة
    protected $fillable = [
        'client_name',
        'email',
        'subject',
        'message',
    ];
}

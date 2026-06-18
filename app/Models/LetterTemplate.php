<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LetterTemplate extends Model
{
    protected $fillable = [
        'document_type',
        'opening',
        'body_template',
        'closing',
    ];
}

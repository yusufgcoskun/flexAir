<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $fillable = [
        'file_name',
        'original_name',
        'path',
        'url',
        'mime_type',
        'size'
    ];
}

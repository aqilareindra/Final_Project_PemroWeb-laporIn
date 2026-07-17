<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
    'location',
    'category',
    'description',
    'photo',
    'status',
];
}

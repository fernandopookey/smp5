<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageHeaderImage extends Model
{
    use HasFactory;

    protected $table = 'page_header_images';

    protected $fillable = [
        'image'
    ];
}
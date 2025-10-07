<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'note',
        'slug'
    ];

    // public function galleryImage()
    // {
    //     return $this->hasMany(GalleryImage::class, 'gallery_id');
    // }

    public function images()
    {
        return $this->hasMany(GalleryImage::class, 'gallery_id');
    }

    // kalau hanya mau 1 gambar (misalnya pertama)
    public function firstImage()
    {
        return $this->hasOne(GalleryImage::class, 'gallery_id')->oldest();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty("title")) {
                $model->slug = Str::slug($model->title);
            }
        });
    }
}
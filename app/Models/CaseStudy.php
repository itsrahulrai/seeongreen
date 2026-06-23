<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'location',
        'project_type',
        'image',
        'overview',
        'features',
        'capacity_kw',
        'industry',
        'completion_time',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'status',
    ];

    protected $casts = [
        'features' => 'array'
    ];
}

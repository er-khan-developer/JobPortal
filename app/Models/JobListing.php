<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'job_id',
        'category',
        'title',
        'company_name',
        'location',
        'salary',
        'schedule_type',
        'description',
        'source_board',
        'apply_options', 
        'thumbnail',
        'posted_at_text',
    ];

    // Automatically cast the JSON column to a PHP array
    protected $casts = [
        'apply_options' => 'array',
    ];
}

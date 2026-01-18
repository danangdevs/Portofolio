<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'demo_url',
        'github_url',
        'technologies',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get technologies as an array
     */
    public function getTechnologiesArrayAttribute(): array
    {
        return $this->technologies ? explode(',', $this->technologies) : [];
    }
}

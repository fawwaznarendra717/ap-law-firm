<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PracticeArea extends Model
{
    protected $fillable = [
        'code',
        'title',
        'slug',
        'summary',
        'description',
        'scopes',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopesList(): array
    {
        if (! $this->scopes) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $this->scopes) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }
}
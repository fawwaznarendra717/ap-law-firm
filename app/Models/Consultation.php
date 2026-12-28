<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'full_name',
        'contact',
        'topic_slug',
        'topic_label',
        'message',
        'status',
        'admin_notes',
    ];

    public function statusLabel(): string
    {
        return match ($this->status) {
            'in_progress' => 'Diproses',
            'done' => 'Selesai',
            default => 'Baru',
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'in_progress' => 'badge-warning',
            'done' => 'badge-active',
            default => 'badge-info',
        };
    }
}
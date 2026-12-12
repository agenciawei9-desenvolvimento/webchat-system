<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Workspace extends Model
{
    protected $fillable = [
        'name', 'slug', 'welcome_message', 'primary_color', 'is_active', 'webhook_url', 'auto_start_message'
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function conversations(): HasMany { return $this->hasMany(Conversation::class); }
    public function flowSteps(): HasMany { return $this->hasMany(FlowStep::class)->orderBy('sort_order')->orderBy('id'); }
}

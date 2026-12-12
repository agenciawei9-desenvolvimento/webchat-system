<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'workspace_id', 'current_step_id', 'client_name', 'client_phone', 'client_token', 'token_issued_at', 'status', 'chat_mode', 'awaiting_agent', 'last_message_at'
    ];

    protected $casts = [
        'token_issued_at' => 'datetime',
        'last_message_at' => 'datetime',
        'awaiting_agent' => 'boolean',
    ];

    public function workspace(): BelongsTo { return $this->belongsTo(Workspace::class); }
    public function messages(): HasMany { return $this->hasMany(Message::class); }
    public function currentStep(): BelongsTo { return $this->belongsTo(FlowStep::class, 'current_step_id'); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlowOption extends Model
{
    protected $fillable = ['flow_step_id','label','next_step_id','result_message','sort_order'];

    public function step(): BelongsTo { return $this->belongsTo(FlowStep::class, 'flow_step_id'); }
    public function nextStep(): BelongsTo { return $this->belongsTo(FlowStep::class, 'next_step_id'); }
}

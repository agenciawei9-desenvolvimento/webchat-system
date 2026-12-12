<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FlowStep extends Model
{
    protected $fillable = ['workspace_id','title','message','is_start','is_handover','sort_order'];
    protected $casts = ['is_start'=>'boolean','is_handover'=>'boolean'];

    public function workspace(): BelongsTo { return $this->belongsTo(Workspace::class); }
    public function options(): HasMany { return $this->hasMany(FlowOption::class)->orderBy('sort_order')->orderBy('id'); }
}

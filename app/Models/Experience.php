<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Experience extends Model {
    protected $table = 'experiences';
    protected $fillable = ['user_id', 'position_title', 'organization_name', 'start_date', 'end_date', 'is_current', 'description'];
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
}
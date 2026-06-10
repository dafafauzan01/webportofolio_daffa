<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model {
    protected $table = 'projects';
    protected $fillable = ['user_id', 'project_title', 'project_type', 'role', 'client_name', 'start_date', 'end_date', 'is_ongoing', 'description', 'technologies', 'project_url', 'github_url', 'thumbnail'];
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
}
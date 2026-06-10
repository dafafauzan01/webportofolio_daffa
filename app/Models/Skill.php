<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model {
    protected $table = 'skills';
    
    // Pastikan user_id masuk ke fillable agar bisa di-save oleh Filament
    protected $fillable = ['user_id', 'skill_name', 'proficiency_level', 'category'];
    
    // Relasi balik ke model User
    public function user(): BelongsTo { 
        return $this->belongsTo(User::class, 'user_id'); 
    }
}
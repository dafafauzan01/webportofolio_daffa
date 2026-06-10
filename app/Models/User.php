<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser, HasName
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    
    // Sesuaikan dengan ERD database lu yang pake 'nama' dan 'pasword'
    protected $fillable = ['nama', 'email', 'pasword'];
    protected $hidden = ['pasword', 'remember_token'];

    // Mengarahkan password Laravel ke kolom 'pasword' lu
    public function getAuthPassword() { 
        return $this->pasword; 
    }
    
    protected function casts(): array { 
        return ['pasword' => 'hashed']; 
    }
    
    // Mengizinkan user masuk ke panel Filament
    public function canAccessPanel(Panel $panel): bool { 
        return true; 
    }
    
    // 🔥 FIX UTAMA: Memaksa Filament membaca kolom 'nama', jika kosong return 'Admin'
    public function getFilamentName(): string { 
        return $this->nama ?? 'Admin'; 
    }

    // Relasi ke tabel lainnya
    public function profiles(): HasOne { return $this->hasOne(Profile::class, 'user_id'); }
    public function skills(): HasMany { return $this->hasMany(Skill::class, 'user_id'); }
    public function experiences(): HasMany { return $this->hasMany(Experience::class, 'user_id'); }
    public function contacts(): HasMany { return $this->hasMany(Contact::class, 'user_id'); }
    public function projects(): HasMany { return $this->hasMany(Project::class, 'user_id'); }
}
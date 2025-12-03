<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
     use SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'class',
        'nis'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi ke polls yang dibuat (untuk admin)
    public function createdPolls()
    {
        return $this->hasMany(Poll::class, 'created_by');
    }

    // Relasi ke votes
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    // Cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Cek apakah user aktif
    public function isActive()
    {
        return $this->status === 'active';
    }

    // Get total votes oleh user
    public function getTotalVotesAttribute()
    {
        return $this->votes()->count();
    }

    // Get polls yang bisa diikuti user (belum vote)
    public function getAvailablePolls()
    {
        return Poll::active()
            ->whereDoesntHave('votes', function ($query) {
                $query->where('user_id', $this->id);
            })
            ->get();
    }

      public function polls()
    {
        return $this->hasMany(Poll::class, 'user_id');
    }


    // Get riwayat vote user
    public function getVotingHistory()
    {
        return $this->votes()
            ->with(['poll', 'option'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    
}
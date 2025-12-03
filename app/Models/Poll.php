<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Poll extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category_id',
        'start_date',
        'end_date',
        'status',
        'created_by'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime'
    ];

    // Relationship ke Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship ke User (creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relationship ke PollChoice
    public function choices()
    {
        return $this->hasMany(PollChoice::class, 'poll_id');
    }

    // Relationship ke Votes
    public function votes()
    {
        return $this->hasMany(Vote::class, 'poll_id');
    }

    // Accessor untuk user_status
    public function getUserStatusAttribute()
    {
        $now = now();
        $start = $this->start_date;
        $end = $this->end_date;

        if ($this->status === 'active' && $now->between($start, $end)) {
            return 'Aktif';
        } elseif ($this->status === 'completed' || $now->gt($end)) {
            return 'Selesai';
        } else {
            return 'Akan Datang';
        }
    }

    // Method isActive() yang missing
    public function isActive()
    {
        $now = Carbon::now();
        return $this->status === 'active' &&
            $now->between($this->start_date, $this->end_date);
    }


    public function isClosed()
    {
        return $this->status === 'closed' || $this->status === 'selesai' || $this->status === 'Selesai';
    }

    // Method tambahan untuk status lainnya
    public function isCompleted()
    {
        try {
            return $this->status === 'completed' || now()->gt($this->end_date);
        } catch (\Exception $e) {
            return $this->status === 'completed';
        }
    }


    public function isDraft()
    {
        return $this->status === 'draft' || $this->status === 'Draft';
    }

    // Scope untuk polling aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    // Scope untuk polling completed
    public function scopeCompleted($query)
    {
        return $query->where(function ($q) {
            $q->where('status', 'completed')
                ->orWhere('end_date', '<', now());
        });
    }
}

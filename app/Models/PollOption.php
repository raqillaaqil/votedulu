<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'poll_id',
        'option_text', 
        'category'
    ];

    // Relasi ke poll
    public function poll()
    {
        return $this->belongsTo(Poll::class, 'poll_id');
    }

    // Relasi ke votes
    public function votes()
    {
        return $this->hasMany(Vote::class, 'poll_option_id');
    }

    // Accessor untuk votes count
    public function getVotesCountAttribute()
    {
        return $this->votes()->count();
    }

    // Hitung percentage dari total votes
    public function getPercentageAttribute()
    {
        $totalVotes = $this->poll->total_votes;
        
        if ($totalVotes === 0) {
            return 0;
        }
        
        return ($this->votes_count / $totalVotes) * 100;
    }
}
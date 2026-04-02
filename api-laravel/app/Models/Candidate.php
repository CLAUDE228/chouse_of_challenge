<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = ['name', 'photo', 'total_votes', 'is_eliminated', 'eliminated_at'];
    protected $appends = ['votes'];

    public function getVotesAttribute()
    {
        return $this->total_votes;
    }

    public function votes_relation()
    {
        return $this->hasMany(Vote::class);
    }
}

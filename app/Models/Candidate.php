<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = ['name', 'party', 'description', 'is_active'];
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}

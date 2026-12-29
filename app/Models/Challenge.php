<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Challenge extends Model
{
    // The original filename and answer must never be duplicated in the database.
    protected $fillable = ['title', 'hint', 'directory', 'created_by'];

    protected $hidden = ['directory'];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diary extends Model
{
    use HasFactory;

    protected $fillable = ["title", "content", "date"];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

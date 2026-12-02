<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoiceCard extends Model
{
    protected $table = 'voice_cards';

    protected $fillable = ['comment', 'score', 'page', 'on_date'];

    protected $casts = ['on_date' => 'date'];
}

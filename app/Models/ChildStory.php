<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChildStory extends Model
{
    protected $table = 'child_stories';

    protected $fillable = ['story_title', 'told_on', 'moral_line', 'age_band', 'told', 'teller', 'script'];

    protected $casts = ['told_on' => 'date', 'told' => 'boolean'];
}

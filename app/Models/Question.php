<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['question_group_id', 'content', 'type', 'points', 'order', 'image_path'];

    public function group()
    {
        return $this->belongsTo(QuestionGroup::class, 'question_group_id');
    }

    public function options()
    {
        return $this->hasMany(Option::class);
    }
}

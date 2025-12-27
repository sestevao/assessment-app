<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = ['title', 'description', 'type', 'time_limit'];

    public function groups()
    {
        return $this->hasMany(QuestionGroup::class)->orderBy('order');
    }

    public function responses()
    {
        return $this->hasMany(Response::class);
    }
}

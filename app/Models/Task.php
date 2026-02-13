<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    protected $fillable = ['title','description','status','due_date','user_id'];

    protected $casts = [
        'due_date' => 'date',
    ];
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use \App\Models\Concerns\Auditable;
    protected $guarded = [];

    protected $casts = ['next_follow_up_at'=>'datetime'];

    public function practiceArea(){ return $this->belongsTo(PracticeArea::class); }
    public function assignedTo(){ return $this->belongsTo(User::class, 'assigned_to'); }
}

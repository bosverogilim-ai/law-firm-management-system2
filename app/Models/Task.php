<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $guarded = [];

    protected $casts = ['due_date'=>'date','completed_at'=>'datetime'];

    public function matter(){ return $this->belongsTo(Matter::class); }
    public function assignee(){ return $this->belongsTo(User::class, 'assigned_to'); }
    public function creator(){ return $this->belongsTo(User::class, 'created_by'); }
    public function department(){ return $this->belongsTo(Department::class); }
    public function comments(){ return $this->hasMany(TaskComment::class)->latest(); }
}

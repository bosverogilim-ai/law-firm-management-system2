<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    protected $guarded = [];

    protected $table = 'attendance_records';

    protected $casts = ['work_date'=>'date','clock_in'=>'datetime','clock_out'=>'datetime'];
public function user(){ return $this->belongsTo(User::class); }
}

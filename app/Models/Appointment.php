<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $guarded = [];

    protected $casts = ['starts_at'=>'datetime','ends_at'=>'datetime'];

    public function client(){ return $this->belongsTo(Client::class); }
    public function matter(){ return $this->belongsTo(Matter::class); }
    public function user(){ return $this->belongsTo(User::class); }
}

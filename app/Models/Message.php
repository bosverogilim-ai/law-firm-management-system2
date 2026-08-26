<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $guarded = [];

    protected $casts = ['read_at'=>'datetime'];

    public function matter(){ return $this->belongsTo(Matter::class); }
    public function sender(){ return $this->belongsTo(User::class, 'sender_id'); }
    public function recipient(){ return $this->belongsTo(User::class, 'recipient_id'); }
}

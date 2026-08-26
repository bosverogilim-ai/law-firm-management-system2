<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationFeed extends Model
{
    protected $guarded = [];

    protected $table = 'notifications_feed';

    protected $casts = ['read_at'=>'datetime'];
public function user(){ return $this->belongsTo(User::class); }
}

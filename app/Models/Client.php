<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use \App\Models\Concerns\Auditable;
    protected $guarded = [];

    public function user(){ return $this->belongsTo(User::class); }
    public function branch(){ return $this->belongsTo(Branch::class); }
    public function matters(){ return $this->hasMany(Matter::class); }
    public function invoices(){ return $this->hasMany(Invoice::class); }
    public function appointments(){ return $this->hasMany(Appointment::class); }
    public function documents(){ return $this->hasMany(Document::class); }
    public function payments(){ return $this->hasMany(Payment::class); }
}

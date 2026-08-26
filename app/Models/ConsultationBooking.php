<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationBooking extends Model
{
    protected $guarded = [];

    protected $casts = ['preferred_date'=>'date'];

    public function practiceArea(){ return $this->belongsTo(PracticeArea::class); }
    public function attorney(){ return $this->belongsTo(Attorney::class); }
    public function assignedTo(){ return $this->belongsTo(User::class, 'assigned_to'); }
}

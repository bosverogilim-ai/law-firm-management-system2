<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matter extends Model
{
    use \App\Models\Concerns\Auditable;
    protected $guarded = [];

    protected $casts = ['opened_date'=>'date','closed_date'=>'date','estimated_value'=>'decimal:2'];

    public function client(){ return $this->belongsTo(Client::class); }
    public function practiceArea(){ return $this->belongsTo(PracticeArea::class); }
    public function leadLawyer(){ return $this->belongsTo(User::class, 'lead_lawyer_id'); }
    public function branch(){ return $this->belongsTo(Branch::class); }
    public function team(){ return $this->belongsToMany(User::class)->withPivot('role_on_matter'); }
    public function notes(){ return $this->hasMany(CaseNote::class)->latest(); }
    public function courtDates(){ return $this->hasMany(CourtDate::class)->orderBy('hearing_at'); }
    public function deadlines(){ return $this->hasMany(Deadline::class)->orderBy('due_at'); }
    public function documents(){ return $this->hasMany(Document::class); }
    public function tasks(){ return $this->hasMany(Task::class); }
    public function appointments(){ return $this->hasMany(Appointment::class); }
    public function invoices(){ return $this->hasMany(Invoice::class); }
    public static function statuses(){ return ['new'=>'New','in_review'=>'In Review','active'=>'Active','pending_court'=>'Pending Court Date','awaiting_client'=>'Awaiting Client','settled'=>'Settled','closed'=>'Closed']; }
}

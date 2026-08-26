<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use \App\Models\Concerns\Auditable;
    protected $guarded = [];

    protected $casts = ['issue_date'=>'date','due_date'=>'date','subtotal'=>'decimal:2','tax'=>'decimal:2','discount'=>'decimal:2','total'=>'decimal:2','amount_paid'=>'decimal:2'];

    public function client(){ return $this->belongsTo(Client::class); }
    public function matter(){ return $this->belongsTo(Matter::class); }
    public function items(){ return $this->hasMany(InvoiceItem::class); }
    public function payments(){ return $this->hasMany(Payment::class); }
    public function getBalanceAttribute(){ return $this->total - $this->amount_paid; }
}

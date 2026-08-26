<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $guarded = [];

    protected $casts = ['is_private'=>'boolean','client_visible'=>'boolean','is_template'=>'boolean','is_precedent'=>'boolean'];

    public function matter(){ return $this->belongsTo(Matter::class); }
    public function client(){ return $this->belongsTo(Client::class); }
    public function uploader(){ return $this->belongsTo(User::class, 'uploaded_by'); }
    public function versions(){ return $this->hasMany(DocumentVersion::class)->orderByDesc('version'); }
}

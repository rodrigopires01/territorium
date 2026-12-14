<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foral extends Model
{
    protected $table = 'forals';

    protected $fillable = [
        'created_user_id',
        'edited_user_id',
        'source',
        'volume',
        'item',
        'page',
        'ini_page',
        'end_page',
        'title',
        'date',
        'year',
        'diploma_family',
        'handwritten_source',
        'notes',
        'summary',
        'transcription',
    ];

    public function createdUser()
    {
        return $this->belongsTo(User::class, 'created_user_id');
    }

    public function editedUser()
    {
        return $this->belongsTo(User::class, 'edited_user_id');
    }

    public function issuers()
    {
        return $this->belongsToMany(Issuer::class, 'foral_issuer')->withTimestamps();
    }

    public function localities()
    {
        return $this->belongsToMany(Locality::class, 'foral_locality')->withTimestamps();
    }
}

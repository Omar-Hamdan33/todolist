<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subtaak extends Model
{
    use HasFactory;

    protected $table = 'subtaken';

    protected $fillable = [
        'TaakId',
        'Titel',
        'IsVoltooid',
        'VoltooidOp',
        'sortering',
        'IsActief',
        'Opmerking'
    ];

    protected $casts = [
        'IsVoltooid' => 'boolean',
        'IsActief' => 'boolean',
        'VoltooidOp' => 'datetime',
        'AangemaaktDatum' => 'datetime',
        'GewijzigdDatum' => 'datetime'
    ];

    public function taak()
    {
        return $this->belongsTo(Taak::class, 'TaakId');
    }

    public function scopeActief($query)
    {
        return $query->where('IsActief', true);
    }

    public function scopeVoltooid($query)
    {
        return $query->where('IsVoltooid', true);
    }
}
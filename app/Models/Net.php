<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Net extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'pond_id',
        'identifier',
        'quantity',
    ];

    // Relationship: Net belongs to a Pond
    public function pond()
    {
        return $this->belongsTo(Pond::class, 'pond_id');
    }

    // Relationship: Net has many StockingLogs
    public function stockingLogs()
    {
        return $this->hasMany(StockingLog::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HarvestLog extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'user_id',       // added
        'pond_id',
        'net_id',        // added
        'type',
        'species',
        'size_inch',
        'fish_qty',
        'price_per_unit',
        'total_amount',
        'buyer_name',
    ];

    // Relation to Pond
    public function pond()
    {
        return $this->belongsTo(Pond::class);
    }

    // Relation to Net
    public function net()
    {
        return $this->belongsTo(Net::class);
    }

    // Relation to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

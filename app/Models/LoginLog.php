<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoginLog extends Model
{
    use HasFactory, SoftDeletes;

    // Fillable fields for mass assignment
    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'logged_in_at',
    ];

    // Optional: treat logged_in_at as a Carbon date
    protected $dates = ['logged_in_at'];

    /**
     * Relationship to the user who logged in
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

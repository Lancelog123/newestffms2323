<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WaterParameter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pond_id', 'week', 'month', 'temperature', 'ph', 'do', 'nitrate'
    ];

    protected $dates = ['deleted_at'];

    // Relation to Pond
    public function pond()
    {
        return $this->belongsTo(Pond::class);
    }

    // Compute alerts dynamically
    public function getAlertsAttribute()
    {
        $alerts = [];

        if ($this->ph < 6.5) {
            $alerts[] = 'pH too low';
        } elseif ($this->ph > 8.5) {
            $alerts[] = 'pH too high';
        }

        if ($this->do < 6) {
            $alerts[] = 'Low dissolved oxygen';
        }

        if ($this->temperature > 32) {
            $alerts[] = 'High temperature';
        }

        if ($this->nitrate !== null && $this->nitrate > 50) {
            $alerts[] = 'High nitrate';
        }

        return implode(', ', $alerts);
    }

    // Compute prescriptive suggestions dynamically
    public function getSuggestionsAttribute()
    {
        $suggestions = [];

        if ($this->ph < 6.5) {
            $suggestions[] = 'Add lime to increase pH';
        } elseif ($this->ph > 8.5) {
            $suggestions[] = 'Check water source to reduce pH';
        }

        if ($this->do < 6) {
            $suggestions[] = 'Increase aeration or water circulation';
        }

        if ($this->temperature > 32) {
            $suggestions[] = 'Monitor fish stress and provide shade';
        }

        if ($this->nitrate !== null && $this->nitrate > 50) {
            $suggestions[] = 'Perform partial water change';
        }

        return implode(', ', $suggestions);
    }
}

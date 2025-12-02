<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PondTask extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = ['pond_id', 'task_id', 'status', 'date'];

    // The pond this task belongs to
    public function pond()
    {
        return $this->belongsTo(Pond::class);
    }

    // The reusable task template
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}

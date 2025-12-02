<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pond extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'category',
        'location',
        'status',
    ];

    /**
     * ------------------------
     * Relationships
     * ------------------------
     */

    // Nets in this pond
    public function nets()
    {
        return $this->hasMany(Net::class);
    }

    // Stocking logs
    public function stockingLogs()
    {
        return $this->hasMany(StockingLog::class);
    }

    // Workers assigned to this pond via assignments table
    public function workers()
    {
        return $this->belongsToMany(User::class, 'assignments')
                    ->withPivot('pond_id', 'user_id')
                    ->select('users.id', 'users.fullname'); // select only needed columns
    }

    // Daily task entries for this pond (status + date)
    public function pondTasks()
    {
        return $this->hasMany(PondTask::class)
                    ->with('task:id,title,type'); // eager load task info for optimization
    }

    // Reusable task templates assigned to this pond
    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'pond_tasks', 'pond_id', 'task_id')
                    ->withPivot('status', 'date')
                    ->withTimestamps()
                    ->select('tasks.id', 'tasks.title', 'tasks.type'); // select only needed columns
    }
}

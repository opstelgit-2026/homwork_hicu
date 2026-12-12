<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DayWiseAssignModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'day_id',
        'listening_module_id',
        'reading_module_id',
        'writing_module_id',
        'speaking_module_id',
        'start_time',
        'end_time',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    /**
     * off | upcoming | running | expired
     */
    public function getTimeStatusAttribute()
    {
        if ((int) $this->status !== 1) {
            return 'off';
        }

        $now = Carbon::now();

        if ($this->start_time && $now->lt($this->start_time)) {
            return 'upcoming';
        }

        if ($this->end_time && $now->gt($this->end_time)) {
            return 'expired';
        }

        return 'running';
    }

    public function getIsRunningAttribute()
    {
        return $this->time_status === 'running';
    }

    /** শুধু চলমান assignment */
    public function scopeRunning($query)
    {
        $now = Carbon::now();

        return $query->where('status', 1)
            ->where(function ($q) use ($now) {
                $q->whereNull('start_time')->orWhere('start_time', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_time')->orWhere('end_time', '>=', $now);
            });
    }

    public function scopeForBatch($query, $batchId)
    {
        return $query->where('batch_id', $batchId);
    }
}
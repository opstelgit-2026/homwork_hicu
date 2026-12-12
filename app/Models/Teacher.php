<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

     protected $table = 'teachers';
 
    protected $fillable = [
        'teacher_id',
        'teacher_name',
        'teacher_email',
        'teacher_phone',
        'teacher_type',
        'password',
    ];
 
    /**
     * Many-to-many with batches via teacher_batches pivot
     */
    public function batches()
    {
        return $this->belongsToMany(
            Batch::class,       // related model
            'teacher_batches',  // pivot table name
            'teacher_id',       // FK এই model এর (teachers.id)
            'batch_id'          // FK related model এর (batches.id)
        );
    }

}

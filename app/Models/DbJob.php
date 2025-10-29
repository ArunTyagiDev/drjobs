<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DbJob extends Model
{
    protected $table = 'db_jobs';
    protected $fillable = ['title', 'company', 'location', 'type', 'salary', 'description', 'is_active', 'created_by'];
    public $timestamps = true;
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

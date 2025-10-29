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

    public function scopeFilter($query, array $filters)
    {
        if (! empty($filters['location'])) {
            $query->where('location', $filters['location']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['min_salary'])) {
            $query->where('salary', '>=', (int) $filters['min_salary']);
        }

        if (isset($filters['max_salary'])) {
            $query->where('salary', '<=', (int) $filters['max_salary']);
        }

        if (isset($filters['is_active'])) {
            $isActive = filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isActive !== null) {
                $query->where('is_active', $isActive);
            }
        }

        return $query;
    }

    public function scopeSearch($query, ?string $q)
    {
        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('company', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        return $query;
    }

    public function scopeSort($query, ?string $sortBy, ?string $order)
    {
        $sortBy = in_array($sortBy, ['salary', 'created_at'], true) ? $sortBy : 'created_at';
        $order = strtolower($order ?? 'desc');
        $order = in_array($order, ['asc', 'desc'], true) ? $order : 'desc';

        return $query->orderBy($sortBy, $order);
    }
}

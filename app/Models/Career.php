<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Career extends Model
{
    protected $fillable = [
        'title', 'slug', 'location', 'type', 'description',
        'requirements', 'responsibilities', 'salary_range',
        'deadline', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'deadline' => 'date'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($career) {
            if (empty($career->slug)) {
                $career->slug = Str::slug($career->title);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('deadline')
                          ->orWhere('deadline', '>=', now());
                    });
    }
}
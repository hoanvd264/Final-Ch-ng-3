<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'price', 'description', 'image', 'status'
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Relationships
    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments')
                    ->withPivot('price_at_enrollment')
                    ->withTimestamps();
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopePriceBetween($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    // Accessors
    public function getLessonCountAttribute()
    {
        return $this->lessons()->count();
    }

    public function getStudentCountAttribute()
    {
        return $this->students()->count();
    }

    public function getRevenueAttribute()
    {
        return $this->enrollments()->sum('price_at_enrollment');
    }
}
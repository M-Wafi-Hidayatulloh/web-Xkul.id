<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'schedule',
        'total_slots',
        'filled_slots',
        'image_url',
        'is_open',
    ];

    public function getSlotsLeftAttribute(): int
    {
        return $this->total_slots - $this->filled_slots;
    }

    public function getSlotsPercentageAttribute(): float
    {
        if ($this->total_slots === 0) return 0;
        return ($this->filled_slots / $this->total_slots) * 100;
    }

    public function getImageDisplayAttribute(): string
    {
        if ($this->image_url) {
            return $this->image_url;
        }

        $categoryConfig = [
            'Kenegaraan' => ['color' => '991b1b', 'icon' => 'flag'],
            'Olahraga' => ['color' => '166534', 'icon' => 'sports_soccer'],
            'Seni' => ['color' => '6b21a8', 'icon' => 'palette'],
            'Kesehatan' => ['color' => '15803d', 'icon' => 'local_hospital'],
            'Kebahasaan' => ['color' => '1e40af', 'icon' => 'translate'],
        ];

        $config = $categoryConfig[$this->category] ?? ['color' => '475569', 'icon' => 'school'];

        return "https://placehold.co/600x400/{$config['color']}/ffffff?text=" . urlencode($this->name);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'registrations')
            ->withPivot('status', 'registered_at')
            ->withTimestamps();
    }
}

<?php

namespace App\Models;

use App\Traits\HasTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    use HasTimestamps;

    protected $fillable = [
        'name', 
        'slug', 
        'description', 
        'parent_id', 
        'type', 
        'icon'
    ];

    public function threads(): HasMany
    {
        return $this->hasMany(Thread::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function isMain(): bool
    {
        return $this->type === 'main';
    }

    public function isFiksi(): bool
    {
        return $this->type === 'fiksi';
    }

    public function isNonFiksi(): bool
    {
        return $this->type === 'non_fiksi';
    }

    public function isSub(): bool
    {
        return $this->type === 'sub';
    }

    public function id(): int
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function slug(): string
    {
        return $this->slug;
    }

    public function description(): ?string
    {
        return $this->description;
    }

    public function icon(): ?string
    {
        return $this->icon;
    }
}

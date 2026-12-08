<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'display_name',
        'full_name',
        'birthday',
        'headline',
        'bio',
        'status_text',
        'location',
        'hobbies',
        'facebook_url',
        'facebook_handle',
        'discord_handle',
        'email',
        'avatar_path',
    ];

    protected function casts(): array
    {
        return [
            'hobbies' => 'array',
        ];
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        if (str_starts_with($this->avatar_path, 'data:') || str_starts_with($this->avatar_path, 'http://') || str_starts_with($this->avatar_path, 'https://')) {
            return $this->avatar_path;
        }

        return '/storage/'.ltrim($this->avatar_path, '/');
    }
}

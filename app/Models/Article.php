<?php

namespace App\Models;

use App\Enums\Priority;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $url
 * @property string|null $description
 * @property string|null $image_url
 * @property int|null $category_id
 * @property \App\Enums\Priority $priority
 * @property bool $read
 * @property bool $liked
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Article extends Model
{
    protected $fillable = ['user_id', 'title', 'category_id', 'url', 'description', 'image_url', 'priority', 'liked', 'read'];

    protected $casts = [
        'priority' => Priority::class,
        'liked' => 'boolean',
        'read' => 'boolean',
    ];
}

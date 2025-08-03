<?php

namespace Omed\Models;

use ApiPlatform\Metadata\ApiResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ApiResource()]
class Post extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'cms_posts';

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}

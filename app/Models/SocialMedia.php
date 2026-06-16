<?php

namespace App\Models;

use CodeIgniter\Model;

class SocialMedia extends Model
{
    protected $table            = 'social_media';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'instagram_url',
        'tiktok_url',
        'youtube_url'
    ];
}

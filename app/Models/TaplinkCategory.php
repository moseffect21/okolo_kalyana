<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaplinkCategory extends Model
{
    use HasFactory;

    public const PROJECT_OKOLOKALYANA = 'okolokalyana';

    public const PROJECT_NOSACHEV = 'nosachev';

    public const PROJECTS = [
        self::PROJECT_OKOLOKALYANA => 'okolokalyana.ru',
        self::PROJECT_NOSACHEV => 'nosachev.online',
    ];

    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'updated_at',
        'created_at',
    ];
    
    public function links()
    {
        return $this->hasMany('App\Models\Taplink', 'category_id', 'id');
    }

    public function scopeForProject($query, string $project)
    {
        return $query->where('project', $project);
    }
}

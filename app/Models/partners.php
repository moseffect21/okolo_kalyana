<?php

namespace App\Models;

use Composer\DependencyResolver\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class partners extends Model
{
    use HasFactory;

    public const PROJECT_OKOLOKALYANA = 'okolokalyana';

    public const PROJECT_NOSACHEV = 'nosachev';

    public const PROJECTS = [
        self::PROJECT_OKOLOKALYANA => 'okolokalyana.ru',
        self::PROJECT_NOSACHEV => 'nosachev.online',
    ];

    protected $guarded = ['id'];

    public function setUrlAttribute($value): void
    {
        $this->attributes['url'] = ($value === null || $value === '') ? null : $value;
    }

    public function scopeForProject($query, string $project)
    {
        return $query->where('project', $project);
    }

    public function videos()
    {
        return $this->hasMany('App\Models\articles', 'partner_id', 'id')->where('type', 'video');
    }
    public function articles()
    {
        return $this->hasMany('App\Models\articles', 'partner_id', 'id')->where('type', 'article');
    }
    public function brand()
    {
        return $this->hasOne('App\Models\Brand', 'id', 'brand_id');
    }
    public function fillers()
    {
        return $this->hasMany('App\Models\TobaccoFiller', 'brand_id', 'brand_id')->orderBy('updated_at', 'desc')->limit(5);
    }
}

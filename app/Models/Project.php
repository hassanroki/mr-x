<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    // Project model properties
    protected $fillable = [
        'title',
        'previewLink',
        'thumbnailLink',
        'details',
    ];
}

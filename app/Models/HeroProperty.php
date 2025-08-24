<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroProperty extends Model
{
    // Protected fillable attributes
    protected $fillable = [
        'keyLine',
        'title',
        'short_title',
        'image',
    ];
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;
    // Protected attributes
    protected $fillable = [
        'duration',
        'title',
        'designation',
        'details',
    ];
}

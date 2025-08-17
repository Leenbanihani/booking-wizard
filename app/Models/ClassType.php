<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Session;

class ClassType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'capacity', 'price'];

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }
}

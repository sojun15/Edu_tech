<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Lesson;

class Course extends Model
{
    protected $fillable = ['title','description','price','level','instructor_id'];

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }
}

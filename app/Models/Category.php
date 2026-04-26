<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Category extends Model {
    protected $fillable = ['name', 'slug', 'description', 'question_count'];

    public function questions() {
        return $this->hasMany(Question::class);
    }
}
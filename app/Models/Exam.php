<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model {
    protected $fillable = ['title', 'total_questions', 'duration_minutes', 'pass_percentage', 'is_active'];

    public function attempts() {
        return $this->hasMany(ExamAttempt::class);
    }
}
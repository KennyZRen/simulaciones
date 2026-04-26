<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Question;

class ExamEngine extends Component
{
    // Variables de estado del examen
    public $questions;
    public $currentIndex = 0;
    public $answers = []; 
    public $isFinished = false;
    public $score = 0; 
    
    // Variables de configuración recibidas del Setup
    public $categoryId;
    public $limit;

    // EL ÚNICO MÉTODO MOUNT: Recibe los parámetros de la URL
    public function mount($categoryId = 'all', $limit = 10)
    {
        $this->categoryId = $categoryId;
        $this->limit = $limit;

        // Armamos la consulta base
        $query = Question::with('options')->inRandomOrder()->limit($this->limit);

        // Si el usuario no eligió "all", filtramos por la categoría seleccionada
        if ($this->categoryId !== 'all') {
            $query->where('category_id', $this->categoryId);
        }

        $this->questions = $query->get();
    }

    public function nextQuestion()
    {
        if ($this->currentIndex < count($this->questions) - 1) {
            $this->currentIndex++;
        }
    }

    public function previousQuestion()
    {
        if ($this->currentIndex > 0) {
            $this->currentIndex--;
        }
    }

    public function submitExam()
    {
        $this->score = 0;

        // Recorremos todas las preguntas para calificar
        foreach ($this->questions as $question) {
            $userAnswerId = $this->answers[$question->id] ?? null;

            if ($userAnswerId) {
                $correctOption = $question->options->where('is_correct', true)->first();

                if ($correctOption && $correctOption->id == $userAnswerId) {
                    $this->score++;
                }
            }
        }

        $this->isFinished = true;
    }

    public function render()
    {
        return view('livewire.exam-engine');
    }
}
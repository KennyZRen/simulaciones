<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;

class ExamSetup extends Component
{
    public $categories;
    public $selectedCategory = 'all'; // Por defecto, todas las categorías
    public $questionCount = 10; // Por defecto, práctica rápida

    public function mount()
    {
        // Traemos todas las categorías para llenar el select
        $this->categories = Category::all();
    }

    public function startExam()
    {
        // Redirigimos a la ruta del simulador pasando los parámetros en la URL
        return redirect()->to("/simulador/{$this->selectedCategory}/{$this->questionCount}");
    }

    public function render()
    {
        return view('livewire.exam-setup');
    }
}
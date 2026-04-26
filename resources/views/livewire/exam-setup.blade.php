<div class="max-w-2xl mx-auto p-8 bg-white rounded-xl shadow-lg mt-12 border border-gray-100">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Configuración de la Simulación</h2>
        <p class="text-gray-500 mt-2">Personaliza tu sesión de estudio antes de comenzar.</p>
    </div>
    
    <form wire:submit.prevent="startExam" class="space-y-6">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Tema / Categoría</label>
            <select wire:model="selectedCategory" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border bg-gray-50 text-gray-700 cursor-pointer">
                <option value="all">📚 Examen Completo (Todas las categorías)</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name ?? 'Categoría ' . $category->id }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Cantidad de Preguntas</label>
            <select wire:model="questionCount" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border bg-gray-50 text-gray-700 cursor-pointer">
                <option value="10">⏱️ 10 Preguntas (Práctica rápida)</option>
                <option value="50">📝 50 Preguntas (Sesión corta)</option>
                <option value="90">🧠 90 Preguntas (Media sesión CFA)</option>
                <option value="180">🏆 180 Preguntas (Simulacro Completo)</option>
            </select>
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full flex justify-center py-4 px-4 rounded-lg shadow-md text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform hover:scale-[1.02]">
                Comenzar Simulación CFA
            </button>
        </div>
    </form>
</div>
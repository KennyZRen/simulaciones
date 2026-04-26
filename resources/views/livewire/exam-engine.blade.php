<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-md mt-10">
    @if($isFinished)
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-800 mb-2">¡Simulación Finalizada!</h2>
                <div class="inline-block bg-blue-100 px-6 py-4 rounded-lg mt-4">
                    <p class="text-xl text-blue-800 font-semibold">Tu Puntaje:</p>
                    <p class="text-4xl font-bold text-blue-600">{{ $score }} / {{ count($questions) }}</p>
                    <p class="text-sm text-blue-700 mt-1">
                        ({{ round(($score / count($questions)) * 100) }}%)
                    </p>
                </div>
            </div>

            <div class="space-y-8">
                <h3 class="text-2xl font-bold text-gray-800 border-b pb-2">Revisión de Preguntas</h3>
                
                @foreach($questions as $index => $question)
                    @php
                        $userAnswerId = $answers[$question->id] ?? null;
                        $correctOption = $question->options->where('is_correct', true)->first();
                        $isCorrect = $userAnswerId == $correctOption->id;
                    @endphp

                    <div class="bg-gray-50 p-6 rounded-lg border {{ $isCorrect ? 'border-green-300' : 'border-red-300' }}">
                        <p class="font-semibold text-gray-800 mb-4">
                            {{ $index + 1 }}. {{ $question->body }}
                        </p>

                        <div class="space-y-2 mb-4">
                            @foreach($question->options as $option)
                                @php
                                    $optionClass = 'text-gray-600';
                                    if ($option->is_correct) {
                                        $optionClass = 'text-green-600 font-bold'; // La correcta siempre en verde
                                    } elseif ($userAnswerId == $option->id && !$option->is_correct) {
                                        $optionClass = 'text-red-600 font-bold line-through'; // La que marcó mal en rojo
                                    }
                                @endphp
                                <p class="{{ $optionClass }}">
                                    {{ $option->label }}. {{ $option->body }}
                                    @if($userAnswerId == $option->id)
                                        <span class="text-xs ml-2 bg-gray-200 px-2 py-1 rounded text-gray-700">(Tu respuesta)</span>
                                    @endif
                                </p>
                            @endforeach
                        </div>

                        @if($question->explanation)
                            <div class="bg-white p-4 rounded border border-gray-200 text-sm text-gray-700">
                                <strong>Explicación:</strong> {{ $question->explanation }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <button onclick="location.reload()" class="bg-gray-800 text-white px-6 py-3 rounded shadow hover:bg-gray-900 transition-colors">
                    Volver a intentar
                </button>
            </div>
        </div>
    @else
        @php
            $currentQuestion = $questions[$currentIndex];
        @endphp

        <div class="mb-6 flex justify-between items-center border-b pb-4">
            <span class="text-sm font-semibold text-gray-500 uppercase">
                Pregunta {{ $currentIndex + 1 }} de {{ count($questions) }}
            </span>
            <span class="text-sm font-semibold text-blue-600">
                Categoría: CFA Level I
            </span>
        </div>

        <div class="mb-8">
            <h3 class="text-xl text-gray-800 leading-relaxed font-medium">
                {{ $currentQuestion->body }}
            </h3>
        </div>

        <div class="space-y-4 mb-8">
            @foreach($currentQuestion->options as $option)
                <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition-colors {{ isset($answers[$currentQuestion->id]) && $answers[$currentQuestion->id] == $option->id ? 'bg-blue-50 border-blue-400' : 'border-gray-200' }}">
                    
                    <input 
                        type="radio" 
                        wire:model.live="answers.{{ $currentQuestion->id }}" 
                        value="{{ $option->id }}" 
                        class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500"
                    >
                    <span class="ml-4 text-gray-700">
                        <strong class="mr-2">{{ $option->label }}.</strong> {{ $option->body }}
                    </span>
                </label>
            @endforeach
        </div>

        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
            <div>
                @if($currentIndex > 0)
                    <button wire:click="previousQuestion" class="px-6 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition-colors">
                        &larr; Anterior
                    </button>
                @endif
            </div>

            <div>
                @if($currentIndex < count($questions) - 1)
                    <button wire:click="nextQuestion" class="px-6 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700 transition-colors">
                        Siguiente &rarr;
                    </button>
                @else
                    <button wire:click="submitExam" class="px-6 py-2 bg-green-600 text-white rounded shadow hover:bg-green-700 transition-colors">
                        Finalizar Simulación
                    </button>
                @endif
            </div>
        </div>
    @endif
</div>
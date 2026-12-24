<?php

namespace App\Livewire\Portal;

use App\Models\Surrogate;
use App\Support\SurrogateQuestionnaire;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * The entry questionnaire. It can be submitted once; later changes go through the agency.
 */
#[Title('Questionnaire')]
class Questionnaire extends Component
{
    /**
     * @var array<string, mixed>
     */
    public array $answers = [];

    /**
     * Explanations for choice questions answered "Other".
     *
     * @var array<string, string>
     */
    public array $other = [];

    public function mount(): void
    {
        $surrogate = $this->surrogate;

        foreach (SurrogateQuestionnaire::questions() as $key => $question) {
            $this->answers[$key] = $question['type'] === 'sources' ? [] : '';
        }

        $this->answers = [
            ...$this->answers,
            'first_name' => $surrogate->first_name,
            'last_name' => $surrogate->last_name,
            'email' => $surrogate->email,
            'cellphone' => (string) $surrogate->phone,
            'location' => $surrogate->location(),
        ];
    }

    #[Computed]
    public function surrogate(): Surrogate
    {
        $surrogate = auth()->user()->surrogate;

        abort_if($surrogate === null, 404);

        return $surrogate;
    }

    public function submit(): void
    {
        $surrogate = $this->surrogate;

        if ($surrogate->questionnaire_submitted_at !== null) {
            return;
        }

        $this->answers['email'] = $surrogate->email;

        $this->validate(SurrogateQuestionnaire::rules(), attributes: SurrogateQuestionnaire::attributes());

        $answers = [];

        foreach (SurrogateQuestionnaire::questions() as $key => $question) {
            $answer = $this->answers[$key] ?? null;

            if ($question['type'] === 'choice' && $answer === 'Other') {
                $answer = "Other: {$this->other[$key]}";
            }

            $answers[$key] = is_array($answer) ? array_values($answer) : $answer;
        }

        DB::transaction(function () use ($surrogate, $answers): void {
            $surrogate->update([
                'questionnaire' => $answers,
                'questionnaire_submitted_at' => now(),
                'phone' => $surrogate->phone ?: mb_substr($answers['cellphone'], 0, 40),
            ]);
        });

        $this->dispatch('toast', message: 'Questionnaire sent');
    }
}

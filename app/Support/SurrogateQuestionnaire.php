<?php

namespace App\Support;

use Illuminate\Validation\Rule;

/**
 * The entry questionnaire every surrogate completes after signing up.
 *
 * The form, its validation and the agency's view of the answers are all built from this list.
 */
class SurrogateQuestionnaire
{
    public const YES_NO_OPTIONS = ['Yes', 'No', 'Other'];

    public const REFERRAL_SOURCES = ['Google', 'Facebook', 'Instagram', 'Friend', 'Advertisement', 'Newsletter', 'Flyer', 'Blog', 'Newspaper', 'Other'];

    /**
     * @return array<string, array{label: string, type: 'text'|'textarea'|'number'|'choice'|'sources', required: bool}>
     */
    public static function questions(): array
    {
        $question = fn (string $label, string $type = 'text', bool $required = true): array => compact('label', 'type', 'required');

        return [
            'first_name' => $question('First name'),
            'middle_name' => $question('Middle name', required: false),
            'last_name' => $question('Last name'),
            'location' => $question('Where do you live? (City, State)'),
            'cellphone' => $question('Cellphone'),
            'email' => $question('Email address'),
            'age' => $question('Age', 'number'),
            'us_resident' => $question('Are you a citizen or legal resident of the U.S.?', 'choice'),
            'has_children' => $question('Do you have any children?', 'choice'),
            'height' => $question('Height'),
            'weight' => $question('Weight'),
            'smokes' => $question('Do you smoke?', 'choice'),
            'drug_free' => $question('Are you drug free?', 'choice'),
            'took_medications' => $question('Have you taken any prescription medications in the past year?', 'choice'),
            'medications' => $question('If yes, please describe in detail which medications you took in the past year', 'textarea', false),
            'employed' => $question('Are you employed?', 'choice'),
            'health_insurance' => $question('Do you have health insurance?', 'choice'),
            'government_support' => $question('Are you receiving any kind of government support?', 'choice'),
            'government_support_details' => $question('If yes, please describe', 'textarea', false),
            'surrogate_before' => $question('Have you been a surrogate before?', 'choice', false),
            'referral_sources' => $question('How did you hear about Inclusive Surrogacy?', 'sources'),
            'referral_other' => $question('If other, please describe', 'textarea', false),
        ];
    }

    /**
     * Validation rules for answers held in the component property named $prefix.
     * Choice questions answered "Other" must be explained under "other.{key}".
     *
     * @return array<string, list<mixed>>
     */
    public static function rules(string $prefix = 'answers'): array
    {
        $rules = [];

        foreach (self::questions() as $key => $question) {
            $presence = $question['required'] ? 'required' : 'nullable';

            $rules["{$prefix}.{$key}"] = match ($question['type']) {
                'text' => [$presence, 'string', 'max:255'],
                'textarea' => [$presence, 'string', 'max:2000'],
                'number' => [$presence, 'integer', 'between:18,99'],
                'choice' => [$presence, Rule::in(self::YES_NO_OPTIONS)],
                'sources' => [$presence, 'array'],
            };

            if ($question['type'] === 'choice') {
                $rules["other.{$key}"] = ["required_if:{$prefix}.{$key},Other", 'nullable', 'string', 'max:255'];
            }
        }

        $rules["{$prefix}.referral_sources.*"] = [Rule::in(self::REFERRAL_SOURCES)];

        return $rules;
    }

    /**
     * Readable names for validation messages.
     *
     * @return array<string, string>
     */
    public static function attributes(string $prefix = 'answers'): array
    {
        $attributes = [];

        foreach (array_keys(self::questions()) as $key) {
            $attributes["{$prefix}.{$key}"] = 'answer';
            $attributes["other.{$key}"] = 'explanation';
        }

        return $attributes;
    }
}

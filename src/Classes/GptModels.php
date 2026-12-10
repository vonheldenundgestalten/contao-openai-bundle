<?php

namespace Codebuster\GptBundle\Classes;

class GptModels
{
    public const DEFAULT_MODEL = 'gpt-6-luna';

    public const SUPPORTED_MODELS = [
        'gpt-6-luna',
        'gpt-6.1-terra',
        'gpt-6.2-sol',
        'gpt-6.1-sol',
        'gpt-5.6-luna',
        'gpt-5.6-terra',
        'gpt-5.6-sol',
        'gpt-5.4-mini',
        'gpt-5.4',
    ];

    // These models reject reasoning effort "none", so they reason briefly and ignore temperature.
    public const REASONING_MODELS = ['gpt-6.2-sol', 'gpt-6.1-sol'];

    // Retired or retiring models and their replacements, following the OpenAI deprecation list
    // (https://developers.openai.com/api/docs/deprecations).
    public const REPLACEMENTS = [
        'gpt-3.5-turbo' => 'gpt-5.6-terra',
        'gpt-3.5-turbo-instruct' => 'gpt-6-luna',
        'gpt-4' => 'gpt-5.6-sol',
        'gpt-4-turbo' => 'gpt-5.6-sol',
        'gpt-4o' => 'gpt-6-luna',
        'gpt-4o-mini' => 'gpt-6-luna',
        'gpt-4.1' => 'gpt-6-luna',
        'gpt-4.1-mini' => 'gpt-6-luna',
        'o3-mini' => 'gpt-5.6-sol',
        'o3-mini-2025-01-31' => 'gpt-5.6-sol',
        'gpt-5' => 'gpt-6.2-sol',
        'gpt-5-mini' => 'gpt-6.1-terra',
        'gpt-5-nano' => 'gpt-6-luna',
        'gpt-5.4-nano' => 'gpt-6-luna',
    ];

    /**
     * Returns the saved model if it is still supported, its replacement if it
     * was retired, or the default model.
     */
    public static function resolve(mixed $model): string
    {
        $model = (string) $model;

        if (in_array($model, self::SUPPORTED_MODELS, true)) {
            return $model;
        }

        return self::REPLACEMENTS[$model] ?? self::DEFAULT_MODEL;
    }
}

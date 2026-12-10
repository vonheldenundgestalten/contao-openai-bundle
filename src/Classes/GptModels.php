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

    /**
     * Returns the saved model if it is still supported, otherwise the default
     * model, so retired models keep working.
     */
    public static function resolve(mixed $model): string
    {
        $model = (string) $model;

        if (in_array($model, self::SUPPORTED_MODELS, true)) {
            return $model;
        }

        return self::DEFAULT_MODEL;
    }
}

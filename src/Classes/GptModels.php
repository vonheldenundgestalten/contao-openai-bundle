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

    // Shutdown dates from the OpenAI deprecation list (https://developers.openai.com/api/docs/deprecations).
    public const SHUTDOWN_DATES = [
        'gpt-3.5-turbo' => '2026-10-23',
        'gpt-4' => '2026-10-23',
        'gpt-4-turbo' => '2026-10-23',
        'gpt-4.1-nano' => '2026-10-23',
        'o3-mini' => '2026-10-23',
        'o3-mini-2025-01-31' => '2026-10-23',
        'gpt-5' => '2026-12-11',
        'gpt-5-mini' => '2026-12-11',
        'gpt-5-nano' => '2026-12-11',
        'gpt-4o' => '2027-01-14',
        'gpt-4o-mini' => '2027-01-14',
        'gpt-4.1' => '2027-01-14',
        'gpt-4.1-mini' => '2027-01-14',
        'gpt-5.1' => '2027-04-01',
        'gpt-5.4-nano' => '2027-04-01',
    ];

    // Models are switched to the default model this many days before their shutdown.
    public const SHUTDOWN_NOTICE_DAYS = 60;

    /**
     * Returns true if OpenAI has shut the model down or will do so within the
     * notice period.
     */
    public static function isExpiring(string $model, ?\DateTimeInterface $today = null): bool
    {
        if (!isset(self::SHUTDOWN_DATES[$model])) {
            return false;
        }

        $today = \DateTimeImmutable::createFromInterface($today ?? new \DateTimeImmutable('today'));
        $switchDate = (new \DateTimeImmutable(self::SHUTDOWN_DATES[$model]))->modify('-' . self::SHUTDOWN_NOTICE_DAYS . ' days');

        return $today >= $switchDate;
    }

    /**
     * Returns the saved model, or the default model if none is saved or the
     * saved one is expiring.
     */
    public static function resolve(mixed $model, ?\DateTimeInterface $today = null): string
    {
        $model = trim((string) $model);

        if ($model === '' || self::isExpiring($model, $today)) {
            return self::DEFAULT_MODEL;
        }

        return $model;
    }

    /**
     * Returns the selectable models, including a saved older model that is not
     * expiring yet, so opening the settings does not replace it.
     */
    public static function getOptions(mixed $savedModel = null): array
    {
        $model = self::resolve($savedModel);

        if (in_array($model, self::SUPPORTED_MODELS, true)) {
            return self::SUPPORTED_MODELS;
        }

        return [...self::SUPPORTED_MODELS, $model];
    }
}

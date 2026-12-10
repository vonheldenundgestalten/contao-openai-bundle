<?php

namespace Contao {
    final class Config
    {
        public static array $values = [];

        public static function get($key)
        {
            return self::$values[$key] ?? null;
        }
    }

    class Backend {}
}

namespace {
    use Codebuster\GptBundle\Classes\GptModels;
    use Codebuster\GptBundle\Controller\GptController;
    use Contao\Config;

    require_once __DIR__ . '/../src/Classes/GptModels.php';
    require_once __DIR__ . '/../src/Controller/GptController.php';
    require_once __DIR__ . '/../src/Resources/contao/dca/tl_gpt_config.php';

    function check(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new RuntimeException($message);
        }
    }

    $controller = new GptController();
    $buildRequest = new ReflectionMethod(GptController::class, 'buildRequestData');
    $buildRequest->setAccessible(true);
    $field = $GLOBALS['TL_DCA']['tl_gpt_config']['fields']['gpt_model_chat'];
    $loadModel = $field['load_callback'][0];

    foreach ($field['options'] as $model) {
        Config::$values = ['gpt_model_chat' => $model, 'gpt_temp' => '0.7', 'gpt_max_tokens' => '500'];
        $data = $buildRequest->invoke($controller, 'Write an SEO title.', 'Page content');
        check($data['model'] === $model && $loadModel($model) === $model, 'Picker and request disagree for ' . $model);
        if (in_array($model, ['gpt-6.2-sol', 'gpt-6.1-sol'], true)) {
            check($data['reasoning_effort'] === 'low', 'Sol requires supported reasoning effort.');
            check(!isset($data['temperature']), 'Sol must omit unsupported temperature.');
            check($data['max_completion_tokens'] === 4596, 'Sol needs allowance for reasoning.');
        } else {
            check($data['temperature'] === 0.7 && $data['max_completion_tokens'] === 500, 'Sampling or token settings changed for ' . $model);
            check($data['reasoning_effort'] === 'none', 'Disable reasoning for ' . $model);
        }
    }

    // Models that are already shut down switch to the default model in picker and request.
    foreach (['gpt-3.5-turbo', 'gpt-4', 'o3-mini', ''] as $model) {
        Config::$values = ['gpt_model_chat' => $model];
        $data = $buildRequest->invoke($controller, 'Write an SEO title.', 'Page content');
        check(!in_array($model, GptModels::getOptions($model), true), 'Shut down model ' . $model . ' still selectable.');
        check($data['model'] === 'gpt-6-luna' && $loadModel($model) === 'gpt-6-luna', 'Shut down model ' . $model . ' must resolve to gpt-6-luna.');
    }

    // Models without a shutdown date are kept and stay selectable.
    Config::$values = ['gpt_model_chat' => 'gpt-5.2', 'gpt_temp' => '0.7'];
    $data = $buildRequest->invoke($controller, 'Write an SEO title.', 'Page content');
    check($data['model'] === 'gpt-5.2' && $loadModel('gpt-5.2') === 'gpt-5.2', 'Model without shutdown date must be kept.');
    check($data['reasoning_effort'] === 'none' && $data['temperature'] === 0.7, 'GPT-5.2 must disable reasoning.');
    check(in_array('gpt-5.2', GptModels::getOptions('gpt-5.2'), true), 'Kept model must stay selectable.');

    // Shutdown window, checked with fixed dates.
    $at = static fn (string $date) => new DateTimeImmutable($date);
    check(GptModels::resolve('gpt-5.4-nano', $at('2026-12-10')) === 'gpt-5.4-nano', 'gpt-5.4-nano is not close to its shutdown yet.');
    check(GptModels::resolve('gpt-5.4-nano', $at('2027-01-31')) === 'gpt-6-luna', 'gpt-5.4-nano must switch 60 days before shutdown.');
    check(GptModels::resolve('gpt-5.4-nano', $at('2027-01-30')) === 'gpt-5.4-nano', 'gpt-5.4-nano must not switch earlier than 60 days before shutdown.');
    check(GptModels::resolve('gpt-4.1-mini', $at('2026-12-10')) === 'gpt-6-luna', 'gpt-4.1-mini shuts down within 60 days.');
    check(GptModels::resolve('gpt-4o', $at('2026-10-01')) === 'gpt-4o', 'gpt-4o was not close to its shutdown in October.');
    check(GptModels::resolve('gpt-5-mini', $at('2026-12-12')) === 'gpt-6-luna', 'gpt-5-mini is shut down.');

    // Models without GPT-5.1+ reasoning controls get no reasoning effort.
    Config::$values = ['gpt_model_chat' => 'gpt-4.5-preview', 'gpt_temp' => '0.7'];
    $data = $buildRequest->invoke($controller, 'Write an SEO title.', 'Page content');
    check(!isset($data['reasoning_effort']) && $data['temperature'] === 0.7, 'Older models must not get reasoning effort.');

    Config::$values = ['gpt_model_chat' => null];
    $data = $buildRequest->invoke($controller, 'Write an SEO title.', 'Page content');
    check($data['model'] === 'gpt-6-luna' && $data['max_completion_tokens'] === 300, 'Default model or token budget changed.');

    foreach (['gpt-6.2-sol', 'gpt-6.1-sol'] as $model) {
        Config::$values = ['gpt_model_chat' => $model];
        $data = $buildRequest->invoke($controller, 'Write an SEO title.', 'Page content');
        check($data['max_completion_tokens'] === 4396, 'Default Sol budget must include reasoning allowance.');
    }
    fwrite(STDOUT, "Model selection tests passed.\n");
}

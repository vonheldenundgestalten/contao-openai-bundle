<?php

namespace Contao {
    final class Config
    {
        public static array $values = [];
        public static array $persisted = [];

        public static function get($key)
        {
            return self::$values[$key] ?? null;
        }

        public static function set($key, $value): void
        {
            self::$values[$key] = $value;
        }

        public static function persist($key, $value): void
        {
            self::$persisted[$key] = $value;
        }

        public static function getInstance(): self
        {
            return new self();
        }

        public function save(): void {}
    }
}

namespace Contao\CoreBundle\Framework {
    class ContaoFramework
    {
        public function initialize(): void {}
    }
}

namespace Contao\CoreBundle\Migration {
    class MigrationResult
    {
        public function __construct(public bool $successful, public string $message) {}
    }

    abstract class AbstractMigration
    {
        protected function createResult(bool $successful, ?string $message = null): MigrationResult
        {
            return new MigrationResult($successful, (string) $message);
        }
    }
}

namespace {
    use Codebuster\GptBundle\Migration\GptModelMigration;
    use Contao\Config;
    use Contao\CoreBundle\Framework\ContaoFramework;

    require_once __DIR__ . '/../src/Classes/GptModels.php';
    require_once __DIR__ . '/../src/Migration/GptModelMigration.php';

    function check(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new RuntimeException($message);
        }
    }

    $migration = new GptModelMigration(new ContaoFramework());

    // Shut down or within 60 days of the shutdown (gpt-4.1-mini: 14 Jan 2027).
    foreach (['gpt-5-mini' => 'gpt-6-luna', 'gpt-4.1-mini' => 'gpt-6-luna', 'gpt-3.5-turbo' => 'gpt-6-luna'] as $model => $replacement) {
        Config::$values = ['gpt_model_chat' => $model];
        Config::$persisted = [];
        check($migration->shouldRun(), 'Migration must run for ' . $model);
        check($migration->run()->successful, 'Migration failed for ' . $model);
        check(Config::$persisted['gpt_model_chat'] === $replacement, $model . ' must be saved as ' . $replacement);
        check(!$migration->shouldRun(), 'Migration must not run twice for ' . $model);
    }

    // Supported models and older models without a shutdown date are kept.
    foreach (['gpt-6-luna', 'gpt-5.4', 'gpt-5.2', 'old-model', '', null] as $model) {
        Config::$values = ['gpt_model_chat' => $model];
        check(!$migration->shouldRun(), 'Migration must not touch ' . var_export($model, true));
    }

    fwrite(STDOUT, "Model migration tests passed.\n");
}

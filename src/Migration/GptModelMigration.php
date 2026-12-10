<?php

namespace Codebuster\GptBundle\Migration;

use Codebuster\GptBundle\Classes\GptModels;
use Contao\Config;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Migration\AbstractMigration;
use Contao\CoreBundle\Migration\MigrationResult;

/**
 * Replaces a saved OpenAI model that is no longer supported, so SEO generation
 * keeps working after OpenAI retires a model.
 */
class GptModelMigration extends AbstractMigration
{
    public function __construct(private readonly ContaoFramework $framework)
    {
    }

    public function shouldRun(): bool
    {
        $model = $this->getSavedModel();

        return $model !== '' && GptModels::resolve($model) !== $model;
    }

    public function run(): MigrationResult
    {
        $model = $this->getSavedModel();
        $replacement = GptModels::resolve($model);

        Config::persist('gpt_model_chat', $replacement);
        Config::set('gpt_model_chat', $replacement);
        Config::getInstance()->save();

        return $this->createResult(true, sprintf('OpenAI model "%s" was replaced with "%s".', $model, $replacement));
    }

    private function getSavedModel(): string
    {
        $this->framework->initialize();

        return (string) Config::get('gpt_model_chat');
    }
}

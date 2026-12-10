# Contao OpenAI Bundle

The purpose of this extension is to quickly and easily generate meta descriptions and titles from page content using ChatGPT (OpenAI). Page content also includes dynamic pages generated through the Contao News extension.

In the screenshot below you can see some settings to get you started with relatively good results.

```
This extension is also available for Contao 5.3+. See the 5.3 branch.
```

## Getting started

Install by hand / command line with
```
composer require vonheldenundgestalten/contao-openai-bundle
```
or through the Contao Manager interface.

Add this to the .htaccess of a project
```
RewriteCond %{REQUEST_URI} !^/_gpt*
```
## Compability

| Contao Version | PHP Version |
|----------------|-------------|
| ^5.3       | ^8.0 |


## Important note

- An OpenAI developer account is required. Sign up [here](https://platform.openai.com/signup). 
- The required token is also created [there](https://platform.openai.com/account/api-keys).
- There is a fee to use the OpenAI API. An overview of OpenAI pricing can be found here: [https://openai.com/pricing](https://openai.com/pricing)
- We tested a lot and so far we haven't gotten more than $5 a month

## TinyMCE Plugin notes
![](docs/tinymce.png)

Please make sure you don't have a custom be_tinyMCE.html5 template. If so, take a look at src/Resources/contao/templates/be_tinyMCE.html5 and adjust the relevant places manually.

## Screenshots

![](docs/preview.png)

## Default configuration

After installation, only the OpenAI API key is required for regular pages. The extension enables page articles, uses the Chat Completions endpoint with `gpt-6-luna`, and prefills ready-to-use prompts for SEO titles and descriptions, a temperature of `0.5`, and a maximum output of `300` tokens. All presets can still be changed in the Contao back end.

GPT-6 Luna is optimized for cost-sensitive, high-volume workloads. GPT-6.1 Terra, GPT-6.2 Sol and GPT-6.1 Sol are available alongside GPT-5.6 Luna/Terra/Sol and GPT-5.4 Mini/GPT-5.4. Deprecated GPT-5.4 Nano, GPT-5 Mini and GPT-4.1 Mini are no longer selectable. When OpenAI retires a model, a saved selection is switched to the replacement recommended by OpenAI (e.g. GPT-5 Mini to GPT-6.1 Terra, GPT-4.1 Mini and GPT-4o to GPT-6 Luna); the database migration (`contao:migrate` or the Contao Manager) saves the new model in the settings, and generation uses the replacement right away even before that. Unknown models fall back to GPT-6 Luna. The replacement list is kept in `src/Classes/GptModels.php`. GPT-6.2 Sol and GPT-6.1 Sol use low reasoning effort, ignore temperature, and adds 4,096 tokens to the configured completion budget for reasoning (the API limit covers both reasoning and visible output). Other supported models retain the configured token budget.

Headlines, rich text, HTML, code, lists, description lists, tables, accordion titles and bodies, captions, and other core descriptive fields are read automatically, including content elements nested inside accordions and element groups. Additional fields selected under **Custom fields** support plain values as well as nested PHP-serialized arrays; markup and structural headline metadata are removed before the page content is sent to OpenAI.

If [`mvo/contao-group-widget`](https://github.com/m-vo/contao-group-widget) is installed, group fields are available under **Custom fields** and are read in their configured element and field order. Both the default serialized storage and entity storage are supported. The integration is optional; without the group widget, regular content extraction is unchanged.

## Hooks

Other bundles can use the `/_gpt` endpoint for their own tables and fields:

- `gptGetContent(string $table, int $id, string $mode): ?string` returns the text that is sent to OpenAI. Return `null` to use the default content extraction.
- `gptGetPrompt(string $mode, string $table, int $id): ?string` returns the prompt. Return `null` to use the prompts from the settings. Modes other than `title` and `description` (e.g. `keywords`) require a prompt from this hook.

```php
#[AsHook('gptGetContent')]
public function getContent(string $table, int $id, string $mode): ?string
{
    return $table === 'tl_product' ? ProductModel::findByPk($id)?->description : null;
}
```

The buttons are then rendered by the other bundle and call `/_gpt?table=tl_product&id=…&mode=…`.

## Best practice

![](docs/settings.png)

- Define a usage limit in the OpenAI API dashboard to control costs.
- English versions of the prompts are:

For the title:
> Write a concise page title consisting of 5 to 6 words for the following text:

For the description:
> Write an informative/emphatic/appealing page description for the following text that contains less than 160 characters including spaces:

For regular pages, the output language is taken from the language configured on the Contao website root and enforced internally. Content-based language detection remains the fallback for other content sources. Existing custom prompts do not need to include a language instruction.

## How to use

- [ ] Insert the OpenAI API key. Model, prompts, temperature, and output length already have recommended defaults.
- [ ] Optionally adjust the model and generation presets.
- [ ] Set optional settings like hidden elements and custom fields
- [ ] optional: add "tl_news" to the allowed tables to active the buttons for the News
- [ ] Go to page settings and use the buttons below SERP preview
- [ ] Enjoy the magic :)

## To-Do

- [ ] Integrate token calculator (e.g. [GPT-3-Encoder-PHP](https://github.com/CodeRevolutionPlugins/GPT-3-Encoder-PHP))
- [ ] Content weighting through ChatGPT as pre-fetch event
- [ ] Define personality profile (role) for Chat completions API model
- [ ] Considerations and testing for the actual maximum character length for the request
- [ ] Make costs per Request more transparent (show used tokens and calculate with OpenAI pricing)
- [ ] do
- [ ] some
- [ ] [magic🪄](https://media.tenor.com/IOEsG9ldvhAAAAAd/mr-bean.gif)

## new Features
- v0.2.0 -> TinyMCE AI-Text generation Dialog
- v1.0.0 -> add Contao 5 compatibility 
- v1.1.0 -> Contao Backend Help Bot powered by CustomGPT

## Support
Contao OpenAI Bundle is a project for the community. Please consider giving feedback or creating pull requests to support the ongoing development.

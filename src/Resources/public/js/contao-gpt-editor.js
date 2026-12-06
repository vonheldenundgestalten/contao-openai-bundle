hugerte.PluginManager.add('contaoGpt', (editor) => {
    editor.options.register('contao_gpt', { processor: 'object' });
    const options = editor.options.get('contao_gpt');

    editor.ui.registry.addButton('ai-text', {
        text: options.button,
        icon: 'typography',
        onAction() {
            editor.windowManager.open({
                title: options.title,
                body: {
                    type: 'panel',
                    items: [{ type: 'textarea', name: 'prompt', label: options.prompt }],
                },
                buttons: [
                    { type: 'cancel', text: options.cancel },
                    { type: 'submit', text: options.insert, primary: true },
                ],
                async onSubmit(dialog) {
                    const url = new URL(options.endpoint, document.baseURI);
                    url.searchParams.set('mode', 'tinymce');
                    url.searchParams.set('prompt', dialog.getData().prompt);
                    dialog.close();

                    try {
                        const response = await fetch(url);
                        const result = await response.json();

                        if (!response.ok || result.success !== true) {
                            throw new Error(result.content || options.failure);
                        }

                        editor.insertContent(result.content);
                    } catch (error) {
                        editor.windowManager.alert(error.message || options.failure);
                    }
                },
            });
        },
    });
});

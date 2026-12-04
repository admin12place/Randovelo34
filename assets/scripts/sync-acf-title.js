wp.domReady(() => {

    // Récupérer le champ ACF "title"
    const acfTitle = document.querySelector('[data-name="title"] input');

    // Vérifier que le champ existe
    if (!acfTitle) return;

    // Synchroniser le titre Gutenberg à chaque frappe
    acfTitle.addEventListener('input', () => {

        wp.data.dispatch('core/editor').editPost({
            title: acfTitle.value
        });

    });

});

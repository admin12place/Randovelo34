
/*GESTION DU MENU BURGER ET DU MAIN MENU À PARTIR DE 783PX*/
const burgerMenu = document.querySelector('.burger-menu');
const menuContainer = document.querySelector('.primary-menu-container');
const menuItems = document.querySelectorAll('.menu-item');

if (burgerMenu && menuContainer) {
    burgerMenu.addEventListener('click', () => {
        burgerMenu.classList.add('undisplayed');
        menuContainer.classList.remove('undisplayed');
    });
}

if (menuItems.length > 0) {
    menuItems.forEach(menuItem => {
        menuItem.addEventListener('click', () => {
            menuContainer.classList.add('undisplayed');
            burgerMenu.classList.remove('undisplayed');
        });
    });

}

/*GESTION DE LA MODALE IMAGE AU CLICK SUR L'IMAGE*/
document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('image-modal');
    const modalImage = document.getElementById('modal-image');
    const closeButton = document.querySelector('.modal-close');

    // Ouverture de la modale
    document.querySelectorAll('.wp-block-image img').forEach(image => {

        image.addEventListener('click', () => {
            modalImage.src = image.src;
            modalImage.alt = image.alt;
            modal.classList.add('active');
        });

    });

    // Fermeture avec la croix
    closeButton.addEventListener('click', () => {
        modal.classList.remove('active');
    });

    // Fermeture en cliquant sur le fond
    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.classList.remove('active');
        }
    });

    // Fermeture avec Echap
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            modal.classList.remove('active');
        }
    });

});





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




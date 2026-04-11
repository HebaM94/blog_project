const navItems = document.querySelector('.nav__items');  //select all elements with the class 'nav__item' and store them in the variable 'navItems'
const openNavBtn = document.querySelector('#open__nav-btn');  //select the element with the class 'nav__toggle' and store it in the variable 'openMenuBtn'
const closeNavBtn = document.querySelector('#close__nav-btn');  //select the element with the class 'nav__close' and store it in the variable 'closeMenuBtn'


const openNav = () => {  //define a function named 'openNav' that will be called when the navigation menu needs to be opened
    navItems.style.display = 'flex';
    openNavBtn .style.display = 'none';
    closeNavBtn.style.display = 'inline-block';
}

const closeNav = () => {  //define a function named 'closeNav' that will be called when the navigation menu needs to be closed
    navItems.style.display = 'none';
    openNavBtn .style.display = 'inline-block';
    closeNavBtn.style.display = 'none';
}

openNavBtn.addEventListener('click', openNav);

closeNavBtn.addEventListener('click', closeNav);


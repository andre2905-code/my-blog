import './bootstrap';

const nav_item = document.querySelectorAll('span#nav-item');
const drop_down = document.querySelectorAll('ul#drop-down');
const chevron = document.querySelectorAll("i.fa-chevron-right");

nav_item.forEach((item, i) => {
	item.addEventListener('click', () => {
		if (!drop_down[i].classList.contains('h-0')) {
			drop_down[i].classList.add('h-0');
			chevron[i].classList.remove('rotate-90');
		} else {
			drop_down[i].classList.remove('h-0');
			chevron[i].classList.add('rotate-90');
		}
	})
})

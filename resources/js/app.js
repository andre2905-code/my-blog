import './bootstrap';

const nav_item = document.querySelectorAll('span#nav-item');
const drop_down = document.querySelectorAll('ul#drop-down');
const chevron = document.querySelectorAll("i.ph-caret-right");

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
});

const createCategoryButton = document.getElementById('create_category');
const closePopupButton = document.querySelector('#close_popup_button')
const modalWrapper = document.querySelector('div#modal-wrapper');

const toggleModal = (element) => {
	/**
	 * Cria função
	 * Parara
	 */
	let opened = !element.classList.contains('hidden');

	if (opened) {
		element.classList.add('hidden')
	} else {
		element.classList.remove('hidden')
	}

	opened = !opened

	console.log(opened)
};

createCategoryButton.addEventListener('click', () => {
	modalWrapper.classList.remove('hidden')
});
closePopupButton.addEventListener('click', () => {
	modalWrapper.classList.add('hidden')
});


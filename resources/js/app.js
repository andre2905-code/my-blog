import './bootstrap';

const createCategoryButton = document.getElementById('create_category');
const closePopupButton = document.querySelector('#close_popup_button')
const modalWrapper = document.querySelector('div#modal-wrapper');

createCategoryButton.addEventListener('click', () => {
	modalWrapper.classList.remove('hidden')
});
closePopupButton.addEventListener('click', () => {
	modalWrapper.classList.add('hidden')
});
modalWrapper.addEventListener('click', () => {
	modalWrapper.classList.add('hidden')
})

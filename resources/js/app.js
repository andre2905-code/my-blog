import './bootstrap';
import Toastify from 'toastify-js';

const toastElement = document.getElementById("admin-toast");

if (toastElement) {
	const { success, error } = toastElement.dataset;

	if (success) {
		Toastify({
			text: success,
			duration: 3000,
			close: true,
			gravity: 'top',
			position: 'center',
			backgroundColor: '#4CAF50',
		}).showToast();
	}

	if (error) {
		Toastify({
			text: error,
			duration: 3000,
			close: true,
			gravity: 'top',
			position: 'right',
			backgroundColor: '#F44336',
		}).showToast();
	}
}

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

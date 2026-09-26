import './bootstrap';
import { Toast } from './alerts';
import Swal from 'sweetalert2';

window.Toast = Toast;

document.addEventListener("DOMContentLoaded", () => {
	document.querySelectorAll('.form-delete').forEach((form) => {
		form.addEventListener('submit', (event) => {
			event.preventDefault();

			Swal.fire({
				title: 'Tem certeza que deseja excluir este recurso?',
				text: 'Essa ação não poderá ser desfeita!',
				icon: 'warning',
				showCancelButton: true,
				cancelButtonColor: '#ed0000',
				cancelButtonText: 'Cancelar',
				confirmButtonColor: '#04d107',
				confirmButtonText: 'Sim, excluir!',
			}).then((result) => {
				if (result.isConfirmed) {
					this.submit();
				}
			})
		});
	});
});

const createCategoryButton = document.getElementById('create_category');
const closePopupButton = document.querySelector('#close_popup_button')
const modalWrapper = document.querySelector('div#modal-wrapper');

if (createCategoryButton && modalWrapper && closePopupButton) {
	createCategoryButton.addEventListener('click', () => {
		modalWrapper.classList.remove('hidden')
	});
	closePopupButton.addEventListener('click', () => {
		modalWrapper.classList.add('hidden')
	});
	modalWrapper.addEventListener('click', () => {
		modalWrapper.classList.add('hidden')
	});
}


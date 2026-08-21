<script src="{{ asset('js/tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>

<script>
	tinymce.init({
		license_key: 'gpl',
		selector: 'textarea#myeditorinstance', // Replace this CSS selector to match the placeholder element for TinyMCE,
		setup: function(editor) {
			editor.on('change', () => editor.save()); // Save the content to the textarea
		},
		plugins: 'code table lists image',
		toolbar: 'code | undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | table | image',
	});
</script>

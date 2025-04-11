/** @type {import('tailwindcss').Config} */
export default {
	content: [
		'./resources/**/*.blade.php',
		'./resources/**/*.js',
	],
  theme: {
		extend: {
			colors: {
				"brown-900": "#573C27",
				"brown-700": "#816550",
				"brown-300": "#AC9786",
				"brown-200": "#D6C4B6",
				"orange-200": "#FFD1AE",
				"orange-300": "#FFB984"
			}
		},
  },
  plugins: [],
}


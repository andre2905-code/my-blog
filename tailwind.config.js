/** @type {import('tailwindcss').Config} */
export default {
	content: [
		'./resources/**/*.blade.php',
		'./resources/**/*.js',
	],
	theme: {
		extend: {
			colors: {
				brown: {
					50: '#F9F5F1',
					100: '#F0EAE4',
					200: '#E0D5C9',
					300: '#CDB9A4',
					400: '#AC8D70',
					500: '#8C7055',
					600: '#73583F',
					700: '#573C27',
					800: '#3F2C1C',
					900: '#291C12',
				},
			},

			fontFamily: {
				'sans': ['Inter', 'system-ui', 'sans-serif'],
				'serif': ['Crimson Text', 'Georgia', 'serif']
			}
		},
	},
	plugins: [],
}


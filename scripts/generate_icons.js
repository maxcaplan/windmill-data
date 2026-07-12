const fantasticon = require('fantasticon');
const fs = require('fs');

const INPUT_DIR = 'assets/icons';
const OUTPUT_DIR = 'generated';

// Create output directory for icons
fs.mkdirSync(OUTPUT_DIR, { recursive: true });

fantasticon.generateFonts({
	name: 'icons',
	fontTypes: [
		fantasticon.FontAssetType.WOFF,
		fantasticon.FontAssetType.WOFF2,
	],
	assetTypes: [],
	inputDir: INPUT_DIR,
	outputDir: OUTPUT_DIR,
});

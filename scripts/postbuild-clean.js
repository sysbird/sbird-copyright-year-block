const fs = require('fs');
const path = require('path');

const rootDir = path.resolve(__dirname, '..');
const buildDir = path.join(rootDir, 'build');

const removeRtlCss = (targetDir) => {
	if (!fs.existsSync(targetDir)) {
		return;
	}

	for (const entry of fs.readdirSync(targetDir)) {
		if (entry.endsWith('-rtl.css')) {
			fs.rmSync(path.join(targetDir, entry), { force: true });
		}
	}
};

removeRtlCss(buildDir);

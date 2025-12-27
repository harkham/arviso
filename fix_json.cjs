const fs = require('fs');
try {
    const content = fs.readFileSync('locales/fr.json', 'utf8');
    // Handle BOM
    const jsonContent = content.replace(/^\uFEFF/, '');
    const data = JSON.parse(jsonContent);
    fs.writeFileSync('locales/fr.json', JSON.stringify(data, null, 4));
    console.log('File reformatted successfully');
} catch (e) {
    console.error('Error:', e.message);
    process.exit(1);
}

const fs = require('fs');
try {
    const content = fs.readFileSync('locales/en.json', 'utf8');
    const jsonContent = content.replace(/^\uFEFF/, '');
    const data = JSON.parse(jsonContent);
    fs.writeFileSync('locales/en.json', JSON.stringify(data, null, 4));
    console.log('File reformatted successfully');
} catch (e) {
    console.error('Error:', e.message);
    process.exit(1);
}

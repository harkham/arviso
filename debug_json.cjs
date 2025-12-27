const fs = require('fs');
try {
    const content = fs.readFileSync('locales/fr.json', 'utf8');
    JSON.parse(content);
    console.log('JSON is valid');
} catch (e) {
    console.log(e.message);
    // Simple line number estimation
    if (e.message.match(/position (\d+)/)) {
        const pos = parseInt(e.message.match(/position (\d+)/)[1]);
        const content = fs.readFileSync('locales/fr.json', 'utf8');
        const lines = content.substring(0, pos).split('\n');
        console.log('Error at approximate line:', lines.length);
        console.log('Context:', lines[lines.length - 1]);
    }
}

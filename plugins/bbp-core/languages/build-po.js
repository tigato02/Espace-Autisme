const fs = require('fs');
const path = require('path');

const potPath = path.join(__dirname, 'bbp-core.pot');
const poPath = path.join(__dirname, 'bbp-core-fr_FR.po');

if (!fs.existsSync(potPath)) {
    console.error('bbp-core.pot not found!');
    process.exit(1);
}

let content = fs.readFileSync(potPath, 'utf8');

// Update headers for French
content = content.replace(/"Language: (en)?\\n"/g, '"Language: fr_FR\\n"');
content = content.replace(/"Language-Team: \\n"/, '"Language-Team: French\\n"\\n"Plural-Forms: nplurals=2; plural=(n > 1);\\n"');
content = content.replace(/"Last-Translator: \\n"/, '"Last-Translator: Auto\\n"');

// Write the initialized PO file
fs.writeFileSync(poPath, content, 'utf8');
console.log(`Successfully initialized ${poPath}. You can now edit this file using Poedit or Loco Translate to add the French translations!`);

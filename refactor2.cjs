const fs = require('fs');
const path = require('path');

const baseDir = path.join(__dirname, 'resources', 'views');

function processAdmin(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    
    // Remove old manual sidebar
    content = content.replace(/[ \t]*<div class="admin-sidebar">[\s\S]*?<a href="\/logout"[\s\S]*?<\/div>\s*<\/div>\s*/g, '');
    
    // Remove include if exists so we don't duplicate
    content = content.replace(/[ \t]*@include\('partials\.admin-sidebar'\)\s*/g, '');

    // Check if it has admin-layout-wrapper
    if (content.includes('<div class="admin-layout-wrapper">')) {
        // Just insert @include after it
        content = content.replace(
            /<div class="admin-layout-wrapper">/,
            '<div class="admin-layout-wrapper">\n        @include(\'partials.admin-sidebar\')'
        );
        // Ensure admin-content-area exists. If it has page-container but no admin-content-area... 
        // Actually, some pages have <div class="admin-content-area">, some have <div class="page-container"> directly under wrapper.
        // It's safer to just leave it as is if it has wrapper, just inserting the sidebar is enough. 
        // Wait, the instruction says "struktur halaman admin harus menjadi: ... <div class="admin-content-area"> isi halaman </div> </div>"
        // Let's replace <div class="page-container"> with <div class="admin-content-area"> if admin-content-area is missing?
        // Let's check if admin-content-area is missing but page-container is there.
        if (!content.includes('<div class="admin-content-area">') && content.includes('<div class="page-container">')) {
             content = content.replace(/<div class="page-container">/, '<div class="admin-content-area">\n<div class="page-container">');
             content = content.replace(/<\/body>/, '</div>\n</body>');
        }
    } else {
        // Wrap everything inside <body>
        let bodyMatch = content.match(/<body>([\s\S]*?)<\/body>/);
        if (bodyMatch) {
            let inner = bodyMatch[1].trim();
            let newInner = `<div class="admin-layout-wrapper">\n    @include('partials.admin-sidebar')\n    <div class="admin-content-area">\n        ${inner}\n    </div>\n</div>`;
            content = content.replace(bodyMatch[1], '\n' + newInner + '\n');
        }
    }

    fs.writeFileSync(filePath, content, 'utf8');
    console.log('Processed ' + filePath);
}

function processUser(filePath) {
    let content = fs.readFileSync(filePath, 'utf8');
    
    // Remove old manual navbar
    content = content.replace(/[ \t]*<div class="navbar">[\s\S]*?<a href="\/logout"[\s\S]*?<\/div>\s*<\/div>\s*/g, '');
    
    // Remove old manual user sidebar if any (just in case)
    content = content.replace(/[ \t]*<div class="user-sidebar">[\s\S]*?<a href="\/logout"[\s\S]*?<\/div>\s*<\/div>\s*/g, '');

    // Remove include if exists
    content = content.replace(/[ \t]*@include\('partials\.user-sidebar'\)\s*/g, '');

    if (content.includes('<div class="user-layout-wrapper">')) {
        content = content.replace(
            /<div class="user-layout-wrapper">/,
            '<div class="user-layout-wrapper">\n        @include(\'partials.user-sidebar\')'
        );
        if (!content.includes('<div class="user-content-area">')) {
            // This shouldn't happen if we strictly wrapped it, but if it does, wrap it.
        }
    } else {
        let bodyMatch = content.match(/<body>([\s\S]*?)<\/body>/);
        if (bodyMatch) {
            let inner = bodyMatch[1].trim();
            let newInner = `<div class="user-layout-wrapper">\n    @include('partials.user-sidebar')\n    <div class="user-content-area">\n        ${inner}\n    </div>\n</div>`;
            content = content.replace(bodyMatch[1], '\n' + newInner + '\n');
        }
    }

    fs.writeFileSync(filePath, content, 'utf8');
    console.log('Processed ' + filePath);
}

function walkDir(dir, callback) {
    fs.readdirSync(dir).forEach(f => {
        let dirPath = path.join(dir, f);
        let isDirectory = fs.statSync(dirPath).isDirectory();
        isDirectory ? walkDir(dirPath, callback) : callback(path.join(dir, f));
    });
}

walkDir(path.join(baseDir, 'admin'), (f) => f.endsWith('.blade.php') && processAdmin(f));
walkDir(path.join(baseDir, 'user'), (f) => f.endsWith('.blade.php') && processUser(f));

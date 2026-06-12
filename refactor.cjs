const fs = require('fs');
const path = require('path');

const baseDir = path.join(__dirname, 'resources', 'views');
const adminDir = path.join(baseDir, 'admin');
const userDir = path.join(baseDir, 'user');

function walkDir(dir, callback) {
    fs.readdirSync(dir).forEach(f => {
        let dirPath = path.join(dir, f);
        let isDirectory = fs.statSync(dirPath).isDirectory();
        isDirectory ? walkDir(dirPath, callback) : callback(path.join(dir, f));
    });
}

// Admin Refactor
walkDir(adminDir, function(filePath) {
    if (!filePath.endsWith('.blade.php')) return;
    let content = fs.readFileSync(filePath, 'utf8');
    
    let newContent = content.replace(
        /[ \t]*<div class="admin-sidebar">[\s\S]*?<div class="admin-content-area">/,
        `        @include('partials.admin-sidebar')\n        <div class="admin-content-area">`
    );
    
    if (newContent !== content) {
        fs.writeFileSync(filePath, newContent, 'utf8');
        console.log('Updated ' + filePath);
    }
});

// User Refactor
walkDir(userDir, function(filePath) {
    if (!filePath.endsWith('.blade.php')) return;
    let content = fs.readFileSync(filePath, 'utf8');
    
    // Replace navbar and main-container start with user-layout-wrapper, sidebar, and user-content-area
    let newContent = content.replace(
        /<div class="navbar">[\s\S]*?<div class="main-container">/,
        `<div class="user-layout-wrapper">\n    @include('partials.user-sidebar')\n    <div class="user-content-area">`
    );
    
    if (newContent !== content) {
        // Find </body> and replace it with closing divs
        newContent = newContent.replace(/<\/body>/, '    </div>\n</div>\n</body>');
        fs.writeFileSync(filePath, newContent, 'utf8');
        console.log('Updated ' + filePath);
    }
});

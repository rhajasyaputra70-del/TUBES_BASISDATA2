const fs = require('fs');

function run() {
    const edits = JSON.parse(fs.readFileSync('failed_edits.json', 'utf8'));
    let reversed = 0;
    
    edits.forEach(e => {
        try {
            let filePath = e.file;
            if (filePath.startsWith('"') && filePath.endsWith('"')) {
                filePath = filePath.slice(1, -1);
            }
            if(!fs.existsSync(filePath)) {
                console.log('not found: ' + filePath);
                return;
            }
            
            let content = fs.readFileSync(filePath, 'utf8');
            let tar = JSON.parse(e.changedTo);
            let orig = JSON.parse(e.original);
            
            if(content.includes(tar)) {
                content = content.replace(tar, orig);
                fs.writeFileSync(filePath, content, 'utf8');
                console.log('Reverted ' + e.desc + ' in ' + filePath);
                reversed++;
            } else {
                let normTar = tar.replace(/\r\n/g, '\n').trim();
                let normOrig = orig.replace(/\r\n/g, '\n').trim();
                let normContent = content.replace(/\r\n/g, '\n');
                
                if(normContent.includes(normTar)) {
                    console.log('Reverted (normalized) ' + e.desc + ' in ' + filePath);
                    let res = normContent.replace(normTar, normOrig);
                    fs.writeFileSync(filePath, res, 'utf8');
                    reversed++;
                } else {
                    console.log('Could not match ' + e.desc + ' in ' + filePath);
                }
            }
        } catch(err) {
            console.error(err);
        }
    });
    console.log('Total reversed: ' + reversed);
}

run();

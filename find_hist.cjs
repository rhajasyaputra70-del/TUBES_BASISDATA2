const fs=require('fs'); 
const path=require('path'); 
const histDir = 'C:\\Users\\LENOVO\\AppData\\Roaming\\Code\\User\\History'; 
const targetFiles = ['my-requests.blade.php', 'feedback.blade.php', 'leave.blade.php', 'join.blade.php', 'create.blade.php']; 
const results = {}; 
fs.readdirSync(histDir).forEach(dir => { 
    const dirPath = path.join(histDir, dir); 
    if(fs.statSync(dirPath).isDirectory()) { 
        if(fs.existsSync(path.join(dirPath, 'entries.json'))) { 
            try { 
                const entries = JSON.parse(fs.readFileSync(path.join(dirPath, 'entries.json'), 'utf8')); 
                const resPath = entries.resource; 
                if(targetFiles.some(tf => resPath.includes(tf))) { 
                    const sorted = entries.entries.sort((a,b) => b.timestamp - a.timestamp); 
                    const lastId = sorted[0].id; 
                    results[resPath] = fs.readFileSync(path.join(dirPath, lastId), 'utf8'); 
                } 
            } catch(e){} 
        } 
    } 
}); 
targetFiles.forEach(tf => { 
    const matched = Object.keys(results).find(k => k.includes(tf)); 
    if(matched) { 
        console.log('Found ' + tf); 
        fs.writeFileSync('temp_' + tf.replace(/\\|\//g, '_'), results[matched], 'utf8'); 
    } 
});

const fs = require('fs');
const path = require('path');
const readline = require('readline');

async function revertChanges(convoId) {
    const logPath = `C:\\Users\\LENOVO\\.gemini\\antigravity-ide\\brain\\${convoId}\\.system_generated\\logs\\transcript.jsonl`;
    if (!fs.existsSync(logPath)) {
        console.log(`Log file not found for ${convoId}`);
        return;
    }

    const edits = [];
    
    const fileStream = fs.createReadStream(logPath);
    const rl = readline.createInterface({
        input: fileStream,
        crlfDelay: Infinity
    });

    for await (const line of rl) {
        if (!line.trim()) continue;
        try {
            const step = JSON.parse(line);
            if (step.tool_calls && step.tool_calls.length > 0) {
                for (const call of step.tool_calls) {
                    if (call.name === 'default_api:replace_file_content' || call.name === 'replace_file_content') {
                        let args = call.args;
                        if (typeof args === 'string') {
                            args = JSON.parse(args);
                        }
                        
                        let targetFile = args.TargetFile;
                        // Remove surrounding quotes if they exist
                        if (targetFile.startsWith('"') && targetFile.endsWith('"')) {
                            targetFile = targetFile.substring(1, targetFile.length - 1);
                        }
                        
                        let targetContent = args.TargetContent;
                        if (targetContent && targetContent.startsWith('"') && targetContent.endsWith('"')) {
                            targetContent = JSON.parse(targetContent); // Unescape the JSON string
                        }
                        
                        let replacementContent = args.ReplacementContent;
                        if (replacementContent && replacementContent.startsWith('"') && replacementContent.endsWith('"')) {
                            replacementContent = JSON.parse(replacementContent); // Unescape the JSON string
                        }

                        edits.push({
                            file: targetFile,
                            targetContent: targetContent,
                            replacementContent: replacementContent,
                            desc: args.Description || args.Instruction || "No description"
                        });
                    }
                }
            }
        } catch(e) {
            console.error("Error parsing line", e);
        }
    }

    console.log(`Found ${edits.length} edits in ${convoId}`);

    // Revert in reverse order
    for (let i = edits.length - 1; i >= 0; i--) {
        const edit = edits[i];
        if (!fs.existsSync(edit.file)) {
            console.log(`File not found: ${edit.file}`);
            continue;
        }

        const content = fs.readFileSync(edit.file, 'utf8');
        
        // Normalize whitespace and line endings for robust matching
        const normContent = content.replace(/\r\n/g, '\n');
        let normRep = (edit.replacementContent || '').replace(/\r\n/g, '\n');
        const normTar = (edit.targetContent || '').replace(/\r\n/g, '\n');

        if (normContent.includes(normRep)) {
            console.log(`Reverting: ${edit.desc} in ${edit.file}`);
            const newContent = normContent.replace(normRep, normTar);
            fs.writeFileSync(edit.file, newContent, 'utf8');
        } else {
            // fallback: let's try removing leading/trailing newlines
            normRep = normRep.trim();
            if (normContent.includes(normRep)) {
                console.log(`Reverting (trimmed fallback): ${edit.desc} in ${edit.file}`);
                const newContent = normContent.replace(normRep, normTar.trim());
                fs.writeFileSync(edit.file, newContent, 'utf8');
            } else {
                console.log(`COULD NOT REVERT: ${edit.desc} in ${edit.file}`);
            }
        }
    }
}

async function main() {
    console.log("Reverting current session...");
    await revertChanges('84f35ec8-3a8e-4cd1-b93b-67838811c8c6');
    
    // For now just current session since that contains the previous edits from this turn
    console.log("Done.");
}

main();

import fs from 'node:fs/promises'
import assert from 'node:assert/strict'
import { execFileSync } from 'node:child_process'

const slug = 'domains-fun-storefront'
const files = ['LICENSE', 'block.json', slug+'.php', 'editor.js', 'readme.txt', 'settings.php', 'style.css', 'uninstall.php']
assert.deepEqual((await fs.readdir(slug)).sort(),files)
for(const file of files){
 const stat = await fs.lstat(slug+'/'+file)
 assert.ok(stat.isFile() && stat.size < 100000)
}
await fs.mkdir('dist',{recursive:true})
const zip = slug+'.zip'
await fs.rm('dist/'+zip,{force:true})
execFileSync('zip',['-Xq','dist/'+zip,...files.map(f=>slug+'/'+f)])
const blueprint = {
 steps:[
  {step:'installPlugin',pluginData:{resource:'bundled',path:zip},options:{activate:true}},
  {step:'runPHP',code:await fs.readFile('tests/portfolio.php','utf8')},
 ],
}
await fs.writeFile('dist/check.json',JSON.stringify(blueprint))
console.log('Ready to test',zip)

import { cpSync, existsSync, mkdirSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';

const __dirname = dirname(fileURLToPath(import.meta.url));
const source = join(__dirname, '..', 'node_modules', 'bootstrap-icons', 'font');
const destination = join(__dirname, '..', 'public', 'vendor', 'bootstrap-icons');

if (!existsSync(source)) {
    console.warn('bootstrap-icons no está instalado; se omite la copia de íconos.');
    process.exit(0);
}

mkdirSync(destination, { recursive: true });
cpSync(join(source, 'bootstrap-icons.min.css'), join(destination, 'bootstrap-icons.min.css'));
cpSync(join(source, 'fonts'), join(destination, 'fonts'), { recursive: true });
console.log('Bootstrap Icons copiado a public/vendor/bootstrap-icons');

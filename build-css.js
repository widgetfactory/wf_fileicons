/* eslint-env node */
// Generates media/plg_system_wf_fileicons/css/*.css from the Font Awesome Free SVGs
// usage: node build-css.js [path/to/Font-Awesome-6/svgs/solid]

const fs = require('fs');
const path = require('path');

const svgDir = process.argv[2] || path.resolve(__dirname, '../Font-Awesome-6/svgs/solid');
const outDir = path.resolve(__dirname, 'media/plg_system_wf_fileicons/css');

// icon, colour, extensions
const types = [
    ['file-pdf', '#d93025', ['pdf']],
    ['file-word', '#2b579a', ['doc', 'docx', 'docm', 'dot', 'dotx', 'odt', 'rtf', 'pages']],
    ['file-excel', '#217346', ['xls', 'xlsx', 'xlsm', 'xlt', 'xltx', 'ods', 'numbers']],
    ['file-csv', '#217346', ['csv', 'tsv']],
    ['file-powerpoint', '#d24726', ['ppt', 'pptx', 'pps', 'ppsx', 'pot', 'potx', 'odp', 'key']],
    ['file-zipper', '#b7791f', ['zip', 'rar', '7z', 'gz', 'tgz', 'tar', 'bz2', 'xz']],
    ['file-image', '#8e44ad', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg', 'bmp', 'tif', 'tiff', 'heic', 'ico']],
    ['file-audio', '#00897b', ['mp3', 'wav', 'ogg', 'oga', 'm4a', 'aac', 'flac', 'wma']],
    ['file-video', '#c2185b', ['mp4', 'm4v', 'webm', 'ogv', 'mov', 'avi', 'wmv', 'mkv', 'mpg', 'mpeg']],
    ['file-lines', '#607d8b', ['txt', 'md', 'log', 'odf', 'epub']],
    ['file-code', '#455a64', ['html', 'htm', 'xml', 'json', 'css', 'js']]
];

const links = ['a.wf_file[href]', 'a.jce_file[href]'];

// links with this class have no icon
const noicon = ':not(.wf_file_noicon)';

function icon(name) {
    let svg = fs.readFileSync(path.join(svgDir, name + '.svg'), 'utf8');

    svg = svg.replace(/<!--[\s\S]*?-->/g, '').replace(/"/g, "'").trim();
    svg = svg.replace(/[<>#%]/g, (c) => encodeURIComponent(c));

    return 'url("data:image/svg+xml,' + svg + '")';
}

// matches the extension at the end of the href, or before a query string or fragment
function selectors(ext) {
    const out = [];

    links.forEach((a) => {
        const base = a.replace('[href]', '');

        out.push(base + '[href$=".' + ext + '" i]::before');
        out.push(base + '[href*=".' + ext + '?" i]::before');
        out.push(base + '[href*=".' + ext + '#" i]::before');
    });

    return out;
}

const banner = '/*! File Icons | icons: Font Awesome Free 6 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free (Icons: CC BY 4.0) */\n';

let css = banner;

// the generic icon, at the same specificity as the file type rules that follow it
css += links.map((a) => a + '::before').join(',\n') + ' {\n' +
    '    --wf-file-icon: ' + icon('file') + ';\n' +
    '    --wf-file-icon-type-color: #607d8b;\n' +
    '}\n\n';

css += links.map((a) => a + noicon + '::before').join(',\n') + ' {\n' +
    '    content: "";\n' +
    '    display: inline-block;\n' +
    '    width: var(--wf-file-icon-size, 1.25em);\n' +
    '    height: var(--wf-file-icon-size, 1.25em);\n' +
    '    margin-inline-end: var(--wf-file-icon-spacing, 0.35em);\n' +
    '    vertical-align: -0.2em;\n' +
    '    background-color: var(--wf-file-icon-color, var(--wf-file-icon-type-color, currentColor));\n' +
    '    -webkit-mask: var(--wf-file-icon) center / contain no-repeat;\n' +
    '    mask: var(--wf-file-icon) center / contain no-repeat;\n' +
    '}\n\n';

types.forEach(([name, colour, exts]) => {
    const list = [];

    exts.forEach((ext) => list.push(...selectors(ext)));

    css += list.join(',\n') + ' {\n' +
        '    --wf-file-icon: ' + icon(name) + ';\n' +
        '    --wf-file-icon-type-color: ' + colour + ';\n' +
        '}\n\n';
});

css += '@media (forced-colors: active) {\n' +
    '    ' + links.map((a) => a + noicon + '::before').join(',\n    ') + ' {\n' +
    '        forced-color-adjust: none;\n' +
    '        background-color: LinkText;\n' +
    '    }\n' +
    '}\n';

// only links with this class, or an icon from JCE 2.9, have an icon
const showicon = ':not(.wf_file_showicon)';

const legacy = 'a.wf_file .wf_file_icon,\na.jce_file .jce_icon';
const legacyShow = 'a.wf_file[href]' + noicon + ':has(.wf_file_icon)::before,\na.jce_file[href]' + noicon + ':has(.jce_icon)::before';
const legacyLinks = 'a.wf_file[href]' + noicon + ':has(.wf_file_icon)::before,\na.jce_file[href]' + noicon + ':has(.jce_icon)::before';

const files = {
    'fileicons.css': css,
    // links that still have an icon image from JCE 2.9 keep it and get no css icon
    'fileicons-keep.css': '/* File Icons - keep existing icon images */\n' + legacyLinks + ' {\n    content: none;\n    display: none;\n}\n',
    // hide the old icon images so every link uses the css icon
    'fileicons-replace.css': '/* File Icons - replace existing icon images */\n' + legacy + ' {\n    display: none;\n}\n\n' + legacyShow + ' {\n    content: "";\n    display: inline-block;\n}\n',
    // only show an icon on links selected with the Icon option
    'fileicons-selected.css': '/* File Icons - selected links only */\n' + links.map((a) => a + showicon + '::before').join(',\n') + ' {\n    content: none;\n    display: none;\n}\n',
    'fileicons-text.css': '/* File Icons - use the link colour */\n:root {\n    --wf-file-icon-color: currentColor;\n}\n'
};

fs.mkdirSync(outDir, { recursive: true });

Object.keys(files).forEach((name) => {
    fs.writeFileSync(path.join(outDir, name), files[name]);
    console.log('wrote ' + name);
});

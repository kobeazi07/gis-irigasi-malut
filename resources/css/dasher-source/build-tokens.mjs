import { readFileSync, writeFileSync } from 'node:fs';

const source = new URL('./tokens.json', import.meta.url);
const target = new URL('../dasher-kit.generated.css', import.meta.url);
const { collection, variables, textStyles } = JSON.parse(readFileSync(source, 'utf8'));

const kebab = (name) => name.toLowerCase().replace(/[^a-z0-9-]+/g, '-');
const variableName = (token) => `--dasher-kit-${kebab(token.name)}`;
const tokenById = new Map(variables.map((token) => [token.id, token]));
const names = new Set(variables.map(variableName));
const modes = new Map(collection.modes.map((mode) => [mode.name, mode.id]));

if (tokenById.size !== 284 || names.size !== 284 || textStyles.length !== 8
    || modes.size !== 2 || !modes.has('Light') || !modes.has('Dark')) {
    throw new Error('The Dasher export must contain 284 unique tokens, 8 text styles and Light/Dark modes.');
}

function cssValue(token, mode) {
    const value = token.valuesByMode[modes.get(mode)];

    if (value && value.type === 'VARIABLE_ALIAS') {
        const targetToken = tokenById.get(value.id);
        if (!targetToken) {
            throw new Error(`Missing alias target ${value.id} for ${token.name}`);
        }
        return `var(${variableName(targetToken)})`;
    }

    if (token.resolvedType === 'COLOR' && value) {
        const channels = [value.r, value.g, value.b].map((channel) => Math.round(channel * 255));
        const alpha = Number(value.a.toFixed(6));
        return `rgb(${channels.join(' ')}${alpha === 1 ? '' : ` / ${alpha}`})`;
    }

    if (token.resolvedType === 'FLOAT' && Number.isFinite(value)) {
        if (/^Typography\/(?:Leading|Weight)\//.test(token.name)
            || ['Focus/opacity', 'Layout/Grid/columns'].includes(token.name)) {
            return String(value);
        }

        return token.name.startsWith('Layout/Breakpoint/') ? `${value / 16}rem` : `${value}px`;
    }

    if (token.resolvedType === 'STRING' && typeof value === 'string' && !/[;{}<>]/.test(value)) {
        return value;
    }

    throw new Error(`Unsupported or missing ${mode} value for ${token.name}`);
}

function utilityNamespace(token) {
    const [group, kind] = token.name.split('/');
    if (group === 'Typography') {
        return { Size: 'text', Weight: 'font-weight', Leading: 'leading', Family: 'font' }[kind];
    }

    if (group === 'Layout') {
        return { Breakpoint: 'breakpoint', Container: 'container' }[kind];
    }

    return {
        Color: 'color',
        Palette: 'color',
        Radius: 'radius',
        Shadow: 'shadow',
        Spacing: 'spacing',
        Size: 'spacing',
    }[group];
}

const light = variables.map((token) => `${variableName(token)}: ${cssValue(token, 'Light')};`);
const dark = variables.flatMap((token) => {
    const darkValue = cssValue(token, 'Dark');
    return darkValue === cssValue(token, 'Light') ? [] : [`${variableName(token)}: ${darkValue};`];
});
const utilities = variables.flatMap((token) => {
    const namespace = utilityNamespace(token);
    if (!namespace) return [];

    // Media and container queries need a compile-time length.
    const value = ['breakpoint', 'container'].includes(namespace) ? cssValue(token, 'Light') : `var(${variableName(token)})`;
    return [`--${namespace}-kit-${kebab(token.name)}: ${value};`];
});

for (const entry of textStyles) {
    const size = kebab(entry.name.replace('Dasher/', ''));
    const style = entry.style;
    const weight = { Regular: 400, Medium: 500, 'Semi Bold': 600, Bold: 700 }[style.font_style];
    if (!weight || style.line_height.unit !== 'pixels' || style.letter_spacing.unit !== 'percent') {
        throw new Error(`Review unsupported text style ${entry.name}`);
    }
    utilities.push(
        `--text-kit-${size}: ${style.font_size}px;`,
        `--text-kit-${size}--line-height: ${style.line_height.value}px;`,
        `--text-kit-${size}--letter-spacing: ${style.letter_spacing.value / 100}em;`,
        `--text-kit-${size}--font-weight: ${weight};`,
    );
}

const block = (selector, values) => `${selector} {\n${values.map((value) => `    ${value}`).join('\n')}\n}`;
const output = [
    '/* Generated from the Dasher UI FigCraft collection. Run node resources/css/dasher-source/build-tokens.mjs. */',
    block('[data-dasher-theme]', light),
    block('[data-dasher-theme="dark"]', dark),
    block('@theme inline static', utilities),
    '',
].join('\n\n');

if (process.argv.includes('--check')) {
    if (readFileSync(target, 'utf8') !== output) {
        throw new Error('Dasher CSS differs from the FigCraft snapshot. Regenerate it.');
    }
    console.log(`Dasher CSS synchronized: ${names.size} tokens, ${modes.size} modes and ${textStyles.length} text styles.`);
} else {
    writeFileSync(target, output);
}

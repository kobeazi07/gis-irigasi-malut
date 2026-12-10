
function colorToCss(color) {
    if (!color) return '#777777';

    if (typeof color === 'string') {
        return color;
    }

    if (Array.isArray(color)) {
        return `rgba(${color[0]}, ${color[1]}, ${color[2]}, ${color[3] ?? 1})`;
    }

    if (typeof color.toJSON === 'function') {
        return colorToCss(color.toJSON());
    }

    if (typeof color === 'object') {
        const r = color.r ?? color.red;
        const g = color.g ?? color.green;
        const b = color.b ?? color.blue;
        const a = color.a ?? color.alpha ?? 1;

        if ([r, g, b].every(Number.isFinite)) {
            return `rgba(${r}, ${g}, ${b}, ${a})`;
        }
    }

    return '#777777';
}

export function generateLegend(activeLayers) {
    return activeLayers.map(item => {
        const graphic = item.layer.graphics?.getItemAt(0);
        const symbol = graphic?.symbol;

        let color = symbol?.color;

        if (!color && symbol?.outline?.color) {
            color = symbol.outline.color;
        }

        return {
            name: item.name,
            color: colorToCss(color)
        };
    });
}

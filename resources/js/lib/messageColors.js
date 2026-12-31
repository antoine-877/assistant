export const messageColors = [
    { value: 'violet', label: 'Violet', background: '#e4d7ff' },
    { value: 'blue', label: 'Bleu', background: '#cce5ff' },
    { value: 'green', label: 'Vert', background: '#c8eddb' },
    { value: 'amber', label: 'Ambre', background: '#ffe3b0' },
];

export function messageBubbleStyle(color) {
    const selected =
        messageColors.find((item) => item.value === color) ?? messageColors[0];

    return { backgroundColor: selected.background, color: '#242039' };
}

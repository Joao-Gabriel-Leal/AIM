import QRCode from 'qrcode';

document.querySelectorAll('[data-qr-code]').forEach(async (node) => {
    const value = node.dataset.qrCode;

    if (!value) {
        return;
    }

    await QRCode.toCanvas(node, value, {
        width: 108,
        margin: 1,
        color: {
            dark: '#e2e8f0',
            light: '#0f172a',
        },
    });
});

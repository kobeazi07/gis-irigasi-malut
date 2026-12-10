
export async function captureMap(view, resolution = 'medium') {

    const resolutionConfig = {
        low: 1,
        medium: 1.5,
        high: 2
    };

    await view.when();

    const screenshot = await view.takeScreenshot({
        format: 'png',
        quality: 100,
        multiplier: resolutionConfig[resolution] || 1.5
    });

    return screenshot.dataUrl;
}

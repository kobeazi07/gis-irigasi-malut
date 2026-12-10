export function getVisibleLayers(layerObjects) {
    return layerObjects.filter(item => {
        return item.layer.visible === true;
    });
}
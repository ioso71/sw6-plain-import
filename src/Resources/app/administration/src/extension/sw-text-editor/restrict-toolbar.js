// Toolbar-Buttons, die Farbe, Schriftart oder Schriftgröße verändern.
export const BLOCKED_BUTTON_TYPES = ['foreColor', 'backColor', 'hiliteColor', 'fontName', 'fontSize'];

/**
 * Entfernt gesperrte Buttons (auch in children) direkt aus dem übergebenen Array.
 *
 * @param {Array<{type: string, children?: Array}>} buttonConfig
 * @returns {Array} dasselbe Array
 */
export function removeBlockedButtons(buttonConfig) {
    for (let index = buttonConfig.length - 1; index >= 0; index -= 1) {
        const button = buttonConfig[index];

        if (BLOCKED_BUTTON_TYPES.includes(button.type)) {
            buttonConfig.splice(index, 1);
        } else if (Array.isArray(button.children)) {
            removeBlockedButtons(button.children);
        }
    }

    return buttonConfig;
}

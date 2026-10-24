// Aufruf: node tests/restrict-toolbar.test.mjs
import assert from 'node:assert/strict';
import { removeBlockedButtons } from '../src/Resources/app/administration/src/extension/sw-text-editor/restrict-toolbar.js';

let failures = 0;
function test(name, fn) {
    try {
        fn();
        console.log(`PASS  ${name}`);
    } catch (error) {
        failures += 1;
        console.log(`FAIL  ${name}\n  ${error.message}`);
    }
}

test('removesColorFontAndSizeButtons', () => {
    const config = [
        { type: 'paragraph' },
        { type: 'foreColor' },
        { type: 'backColor' },
        { type: 'hiliteColor' },
        { type: 'fontName' },
        { type: 'fontSize' },
        { type: 'bold' },
    ];
    removeBlockedButtons(config);
    assert.deepEqual(config.map((button) => button.type), ['paragraph', 'bold']);
});

test('keepsAllOtherButtonsInOrder', () => {
    const types = ['paragraph', 'bold', 'italic', 'underline', 'justify', 'insertUnorderedList', 'insertOrderedList', 'link', 'table', 'codeSwitch', 'undo', 'redo'];
    const config = types.map((type) => ({ type }));
    removeBlockedButtons(config);
    assert.deepEqual(config.map((button) => button.type), types);
});

test('removesBlockedButtonsInsideChildren', () => {
    const config = [{ type: 'justify', children: [{ type: 'justifyLeft' }, { type: 'foreColor' }] }];
    removeBlockedButtons(config);
    assert.deepEqual(config[0].children.map((button) => button.type), ['justifyLeft']);
});

test('returnsSameArrayInstance', () => {
    const config = [{ type: 'foreColor' }];
    assert.equal(removeBlockedButtons(config), config);
});

console.log(`\n${failures === 0 ? 'alle bestanden' : failures + ' Fehler'}`);
process.exit(failures === 0 ? 0 : 1);

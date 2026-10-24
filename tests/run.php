<?php declare(strict_types=1);

// Minimaler Test-Runner ohne Abhängigkeiten (kein PHPUnit/Composer auf dem Entwicklungsrechner).
// Aufruf: php tests/run.php

require_once __DIR__ . '/../src/Service/HtmlStyleStripper.php';

use PlainImport\Service\HtmlStyleStripper;

$failures = 0;
$total = 0;

function check(string $name, string $expected, string $actual): void
{
    global $failures, $total;
    ++$total;
    if ($expected === $actual) {
        echo "PASS  {$name}\n";

        return;
    }
    ++$failures;
    echo "FAIL  {$name}\n  erwartet: {$expected}\n  erhalten: {$actual}\n";
}

$stripper = new HtmlStyleStripper();

check(
    'testRemovesStyleAttribute',
    '<p>A</p>',
    $stripper->strip('<p style="color:red">A</p>')
);

check(
    'testUnwrapsFontTag',
    'A',
    $stripper->strip('<font color="red">A</font>')
);

check(
    'testRemovesWordClassesAndOTags',
    '<p>A</p>',
    $stripper->strip('<p class="MsoNormal">A<o:p></o:p></p>')
);

$allowed = '<h2>T</h2><h3>U</h3><h4>V</h4><ul><li>a</li></ul><ol><li>b</li></ol>'
    . '<table><thead><tr><th>H</th></tr></thead><tbody><tr><td>Z</td></tr></tbody></table>'
    . '<p><a href="https://example.org/x?a=1&amp;b=2">L</a><br><img src="/media/x.png" alt="B"></p>';
check('testKeepsAllowedTags', $allowed, $stripper->strip($allowed));

check(
    'testStripsStyleButKeepsTableAndImage',
    '<table><tr><td>Z</td></tr></table><p><img src="/m.png" alt="B"></p>',
    $stripper->strip('<table style="color:red"><tr><td style="font-size:30px">Z</td></tr></table><p><img src="/m.png" alt="B" style="width:9px"></p>')
);

$plain = '<p>Ümläut &amp; "Zitat"</p>' . "\n" . '<p>Zweiter   Absatz</p>';
check('testReturnsInputUnchangedWithoutStyles', $plain, $stripper->strip($plain));

// --- CmsSlotConfigStyleStripper ---
require_once __DIR__ . '/../src/Service/CmsSlotConfigStyleStripper.php';

use PlainImport\Service\CmsSlotConfigStyleStripper;

$slotStripper = new CmsSlotConfigStyleStripper($stripper);

$config = ['content' => ['source' => 'static', 'value' => '<p style="color:red">A</p>'], 'verticalAlign' => ['source' => 'static', 'value' => null]];
$result = $slotStripper->strip($config);
check('testStripsStyleInTextElementContent', '<p>A</p>', (string) $result['content']['value']);
check('testLeavesOtherKeysUntouched', json_encode($config['verticalAlign'], JSON_THROW_ON_ERROR), json_encode($result['verticalAlign'], JSON_THROW_ON_ERROR));

$clean = ['content' => ['source' => 'static', 'value' => '<p>A</p>'], 'sliderItems' => ['source' => 'static', 'value' => [['url' => 'x', 'style' => 'keep']]]];
check('testUnchangedConfigIsEqual', json_encode($clean, JSON_THROW_ON_ERROR), json_encode($slotStripper->strip($clean), JSON_THROW_ON_ERROR));
check('testDetectsChange', '1', $slotStripper->changes($config) ? '1' : '0');
check('testDetectsNoChange', '0', $slotStripper->changes($clean) ? '1' : '0');

echo "\n{$total} Tests, {$failures} Fehler\n";
exit($failures > 0 ? 1 : 0);

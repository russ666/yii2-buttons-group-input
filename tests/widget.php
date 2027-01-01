<?php

// Run with php tests/widget.php [path to Composer vendor directory].
use russ666\widgets\ButtonsGroupInput;
use yii\base\DynamicModel;

$vendor = isset($argv[1]) ? $argv[1] : dirname(__DIR__) . '/vendor';
require $vendor . '/autoload.php';
require $vendor . '/yiisoft/yii2/Yii.php';
require dirname(__DIR__) . '/ButtonsGroupInput.php';

function checkGroup($config, $expectations)
{
    $html = ButtonsGroupInput::widget($config);
    $document = new DOMDocument();
    $document->loadHTML($html);
    $xpath = new DOMXPath($document);
    foreach ($expectations as $query => $count) {
        if ($xpath->query($query)->length !== $count) {
            throw new RuntimeException("Expected $count matches for $query in $html");
        }
    }
}

$items = [1 => 'First', 2 => '<b>Second</b>'];
checkGroup([
    'name' => 'choice',
    'value' => 2,
    'items' => $items,
    'options' => [
        'id' => 'choices',
        'class' => 'wide',
        'encode' => true,
        'itemOptions' => [
            'data-role' => 'choice',
            'labelOptions' => ['class' => 'extra'],
        ],
    ],
], [
    '//div[@id="choices" and @data-toggle="buttons" and contains(@class,"wide") and contains(@class,"btn-group")]' => 1,
    '//label[contains(@class,"extra") and contains(@class,"btn-default")]/input[@data-role="choice"]' => 2,
    '//label[contains(@class,"active")]' => 1,
    '//input[@checked]' => 1,
    '//label[contains(@class,"active")]/input[@type="radio" and @checked and @value="2"]' => 1,
    '//label[contains(.,"<b>Second</b>")]' => 1,
]);

checkGroup([
    'name' => 'choices',
    'radio' => false,
    'items' => $items,
    'value' => [1],
    'options' => ['itemOptions' => ['class' => 'choice']],
], [
    '//input[@name="choices[]" and @type="checkbox" and @class="choice"]' => 2,
    '//input[@checked and @value="1"]' => 1,
]);

checkGroup([
    'model' => new DynamicModel(['choice' => 2]),
    'attribute' => 'choice',
    'items' => $items,
    'options' => ['name' => 'selected'],
], [
    '//input[@name="selected" and @type="radio" and @checked and @value="2"]' => 1,
    '//div[@id="dynamicmodel-choice"]' => 1,
]);

checkGroup([
    'model' => new DynamicModel(['choices' => [1, 2]]),
    'attribute' => 'choices',
    'name' => 'ignored',
    'radio' => false,
    'items' => $items,
    'options' => ['itemOptions' => ['disabled' => true]],
], [
    '//input[@type="checkbox" and @name="DynamicModel[choices][]" and @disabled and @checked]' => 2,
    '//label[contains(@class,"active")]' => 2,
    '//label/b' => 1,
]);

checkGroup([
    'name' => 'custom',
    'items' => $items,
    'options' => [
        'item' => function ($index, $label, $name, $checked, $value) {
            return '<span>' . $value . '</span>';
        },
    ],
], [
    '//span' => 2,
    '//input' => 0,
]);

echo "Widget checks passed.\n";

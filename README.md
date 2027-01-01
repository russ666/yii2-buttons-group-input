Usage
================

Simple
-----------------------
```php
echo \russ666\widgets\ButtonsGroupInput::widget([
    'name' => 'elements',
    'value' => [2,3],
    'items' => [
        1 => 'Element 1',
        2 => 'Element 2',
        3 => 'Element 3',
    ]
]);
```

Form Input
-----------------------
```php
echo $form->field($model, 'elements')->widget(\russ666\widgets\ButtonsGroupInput::className(), [
    'items' => [
        1 => 'Element 1',
        2 => 'Element 2',
        3 => 'Element 3',
    ]
]);
```

Params
================

type
-----------------------
Bootstrap button type. `primary`, `danger` etc.

size
-----------------------
Bootstrap button size. `lg`, `xs` etc.

radio
-----------------------
Flag to use buttons group as radio or checkboxes.

options
-----------------------
Pass Yii list options to the group. The widget adds `btn-group` to the wrapper
and keeps your classes and attributes. Use `itemOptions` for the inputs and
`itemOptions['labelOptions']` for the Bootstrap buttons.

```php
echo \russ666\widgets\ButtonsGroupInput::widget([
    'name' => 'status',
    'value' => 'open',
    'items' => ['open' => 'Open', 'closed' => 'Closed'],
    'options' => [
        'class' => 'status-filter',
        'encode' => true,
        'itemOptions' => [
            'class' => 'status-input',
            'labelOptions' => ['class' => 'status-button'],
        ],
    ],
]);
```

The default renderer keeps the list's values and selection. Existing HTML
labels still render as HTML. Set `encode` to `true` for plain text, including
user-supplied labels. A custom Yii `item` callback controls its own markup.
When both `model` and `attribute` are set, Yii derives the selection and input
name from the model. Use `options['name']` to override the submitted name.

Example
================
```php
echo \russ666\widgets\ButtonsGroupInput::widget([
    'name' => 'elements',
    'value' => [2,3],
    'items' => [
        1 => 'Element 1',
        2 => 'Element 2',
        3 => 'Element 3',
    ],
    'type' => 'danger',
    'size' => 'xs',
    'radio' => false,
]);
```

<?php

namespace russ666\widgets;

use yii\helpers\Html;
use yii\widgets\InputWidget;

class ButtonsGroupInput extends InputWidget
{
    /**
     * @inheritdoc
     */
    public $items = [];

    /**
     * @inheritdoc
     */
    public $type = 'default';

    /**
     * @inheritdoc
     */
    public $size = 'default';

    /**
     * @var bool
     */
    public $radio = true;

    /**
     * @inheritdoc
     */
    public function run()
    {
        $options = $this->options + [
            'data-toggle' => 'buttons',
            'item' => [$this, 'renderItem'],
        ];
        Html::addCssClass($options, 'btn-group');

        if (!$this->hasModel()) {
            $type = $this->radio ? 'radioList' : 'checkboxList';

            $result = Html::$type(
                $this->name,
                $this->value,
                $this->items,
                $options
            );

        } else {
            $type = $this->radio ? 'activeRadioList' : 'activeCheckboxList';

            $result = Html::$type(
                $this->model,
                $this->attribute,
                $this->items,
                $options
            );
        }

        return $result;
    }

    /**
     * @param int $index
     * @param string $label
     * @param string $name
     * @param bool $checked
     * @param int|string $value
     * @return string
     */
    public function renderItem($index, $label, $name, $checked, $value)
    {
        $input = $this->radio ? 'radio' : 'checkbox';

        $options = isset($this->options['itemOptions']) ? $this->options['itemOptions'] : [];
        $options['value'] = $value;
        $options['checked'] = $checked;
        $options['label'] = !empty($this->options['encode']) ? Html::encode($label) : $label;
        $options['container'] = false;

        $labelOptions = isset($options['labelOptions']) ? $options['labelOptions'] : [];
        Html::addCssClass($labelOptions, 'btn');
        Html::addCssClass($labelOptions, 'btn-' . $this->type);
        Html::addCssClass($labelOptions, 'btn-' . $this->size);
        if ($checked) {
            Html::addCssClass($labelOptions, 'active');
        }
        $options['labelOptions'] = $labelOptions;

        return Html::$input($name, $checked, $options);
    }
}

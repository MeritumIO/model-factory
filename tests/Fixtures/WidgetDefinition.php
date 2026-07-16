<?php

namespace Meritum\ModelFactory\Test\Fixtures;

use Meritum\ModelFactory\Definition;

final class WidgetDefinition extends Definition
{
    public function getModelClass(): string
    {
        return Widget::class;
    }

    public function getDefinition(): array
    {
        return [
            'name'  => $this->faker->word,
            'value' => $this->faker->word,
        ];
    }
}

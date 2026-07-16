<?php

namespace Meritum\ModelFactory\Test;

use Faker\Factory;
use PHPUnit\Framework\TestCase;
use Meritum\ModelFactory\Definition;
use Meritum\ModelFactory\Test\Fixtures\Widget;

final class DefinitionTest extends TestCase
{
    public function test_definition_exposes_the_model_class(): void
    {
        $definition = new class (Factory::create()) extends Definition {
            public function getModelClass(): string
            {
                return Widget::class;
            }

            public function getDefinition(): array
            {
                return [];
            }
        };

        $this->assertSame(Widget::class, $definition->getModelClass());
    }

    public function test_definition_returns_its_attributes(): void
    {
        $definition = new class (Factory::create()) extends Definition {
            public function getModelClass(): string
            {
                return Widget::class;
            }

            public function getDefinition(): array
            {
                return ['name' => 'fixed-name'];
            }
        };

        $this->assertSame(['name' => 'fixed-name'], $definition->getDefinition());
    }
}

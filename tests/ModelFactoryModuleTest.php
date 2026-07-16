<?php

namespace Meritum\ModelFactory\Test;

use Faker\Generator;
use PHPUnit\Framework\TestCase;
use Georgeff\Kernel\Kernel;
use Georgeff\Kernel\Environment;
use Psr\Container\ContainerInterface;
use Georgeff\Database\Contract\DatabaseManagerInterface;
use Meritum\ModelFactory\FactoryOption;
use Meritum\ModelFactory\ModelFactoryModule;
use Meritum\ModelFactory\ModelFactoryInterface;
use Meritum\ModelFactory\Test\Fixtures\Widget;
use Meritum\ModelFactory\Test\Fixtures\WidgetDefinition;

final class ModelFactoryModuleTest extends TestCase
{
    private function kernel(): Kernel
    {
        $kernel = new Kernel(Environment::Testing);

        $kernel->define(DatabaseManagerInterface::class, fn() => $this->createMock(DatabaseManagerInterface::class));

        $kernel->define(
            WidgetDefinition::class,
            fn(ContainerInterface $c) => new WidgetDefinition($c->get(Generator::class))
        )->tag(FactoryOption::DefinitionTag->value);

        $kernel->addModule(new ModelFactoryModule());

        return $kernel;
    }

    public function test_module_registers_a_model_factory(): void
    {
        $kernel = $this->kernel();
        $kernel->boot();

        $factory = $kernel->getContainer()->get(ModelFactoryInterface::class);

        $this->assertInstanceOf(ModelFactoryInterface::class, $factory);
    }

    public function test_registered_model_factory_uses_tagged_definitions(): void
    {
        $kernel = $this->kernel();
        $kernel->boot();

        $factory = $kernel->getContainer()->get(ModelFactoryInterface::class);

        $widget = $factory->make(Widget::class);

        $this->assertInstanceOf(Widget::class, $widget);
    }
}

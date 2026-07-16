<?php

namespace Meritum\ModelFactory;

use Faker\Factory;
use Faker\Generator;
use Georgeff\Kernel\KernelInterface;
use Psr\Container\ContainerInterface;
use Georgeff\Kernel\Module\ModuleInterface;
use Georgeff\Kernel\DI\TagRegistryInterface;
use Georgeff\Database\Contract\DatabaseManagerInterface;

final class ModelFactoryModule implements ModuleInterface
{
    public function register(KernelInterface $kernel): void
    {
        $kernel->define(
            ModelRepositoryInterface::class,
            fn(ContainerInterface $c) => new ModelRepository($c->get(DatabaseManagerInterface::class))
        );

        $kernel->define(Generator::class, fn() => Factory::create());

        $kernel->define(ModelFactoryInterface::class, function (ContainerInterface $c) {
            $tags = $c->get(TagRegistryInterface::class);

            /** @var Definition[] */
            $definitions = $tags->getTagged(FactoryOption::DefinitionTag->value);

            return new ModelFactory($c->get(ModelRepositoryInterface::class), ...$definitions);
        });
    }
}

<?php

namespace Meritum\ModelFactory;

use Faker\Generator;

abstract class Definition
{
    public function __construct(protected readonly Generator $faker) {}

    /**
     * @return class-string
     */
    abstract public function getModelClass(): string;

    /**
     * @return array<string, mixed>
     */
    abstract public function getDefinition(): array;
}

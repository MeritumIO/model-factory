<?php

namespace Meritum\ModelFactory;

use Meritum\Database\Model;
use Meritum\Database\Support\Collection;

interface ModelFactoryInterface
{
    /**
     * Create and hydrate a model without saving
     *
     * @template TModel of Model
     *
     * @param class-string<TModel> $class
     * @param array<string, mixed> $attributes
     *
     * @return TModel
     */
    public function make(string $class, array $attributes = []): Model;

    /**
     * Create and persist a model
     *
     * @template TModel of Model
     *
     * @param class-string<TModel> $class
     * @param array<string, mixed> $attributes
     *
     * @return TModel
     */
    public function create(string $class, array $attributes = []): Model;

    /**
     * Create a collection of models
     *
     * @template TModel of Model
     *
     * @param class-string<TModel> $class
     * @param array<string, mixed> $attributes
     *
     * @return Collection<TModel>
     */
    public function collection(int $count, string $class, array $attributes = [], bool $persist = true): Collection;
}

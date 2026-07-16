<?php

namespace Meritum\ModelFactory;

use Meritum\Database\Model;
use Meritum\Database\Support\Collection;

final class ModelFactory implements ModelFactoryInterface
{
    /**
     * @var Definition[]
     */
    private readonly array $definitions;

    public function __construct(private readonly ModelRepositoryInterface $repo, Definition ...$defintions)
    {
        $this->definitions = $defintions;
    }

    /**
     * @template TModel of Model
     *
     * @param class-string<TModel> $class
     * @param array<string, mixed> $attributes
     *
     * @return TModel
     */
    public function make(string $class, array $attributes = []): Model
    {
        $defintion = array_find($this->definitions, fn($d, $_) => $class === $d->getModelClass());

        if (null === $defintion) {
            throw new \RuntimeException("Definition for class [{$class}] was not found");
        }

        return new $class($attributes + $defintion->getDefinition());
    }

    /**
     * @template TModel of Model
     *
     * @param class-string<TModel> $class
     * @param array<string, mixed> $attributes
     *
     * @return TModel
     */
    public function create(string $class, array $attributes = []): Model
    {
        $model = $this->make($class, $attributes);

        $this->repo->save($model);

        return $model;
    }

    /**
     * @template TModel of Model
     *
     * @param class-string<TModel> $class
     * @param array<string, mixed> $attributes
     *
     * @return Collection<TModel>
     */
    public function collection(int $count, string $class, array $attributes = [], bool $persist = true): Collection
    {
        $models = [];

        for ($i = 0; $i < $count; $i++) {
            $model = $persist ? $this->create($class, $attributes) : $this->make($class, $attributes);

            $pk = $persist ? $model->getPrimaryKeyValue() : $i;

            if (null === $pk) {
                throw new \RuntimeException('Persisted model has no primary key value');
            }

            $models[$pk] = $model;
        }

        return new Collection($models);
    }
}

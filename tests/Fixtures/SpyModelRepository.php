<?php

namespace Meritum\ModelFactory\Test\Fixtures;

use Meritum\Database\Model;
use Meritum\ModelFactory\ModelRepositoryInterface;

final class SpyModelRepository implements ModelRepositoryInterface
{
    /**
     * @var Model[]
     */
    public array $saved = [];

    public function __construct(private readonly bool $result = true) {}

    public function save(Model $model): bool
    {
        if (null === $model->getPrimaryKeyValue()) {
            $model->setPrimaryKeyValue(count($this->saved) + 1);
        }

        $this->saved[] = $model;

        return $this->result;
    }

    public function delete(Model $model): bool
    {
        return true;
    }

    public function find(int|string $pk): ?Model
    {
        return null;
    }

    public function findOrFail(int|string $pk): Model
    {
        throw new \RuntimeException('not implemented');
    }

    public function findBy(string $column, mixed $value): ?Model
    {
        return null;
    }
}

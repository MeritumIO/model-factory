<?php

namespace Meritum\ModelFactory;

use Meritum\Database\Model;
use Meritum\Database\Repository;

/**
 * @internal
 *
 * @extends Repository<Model>
 */
final class ModelRepository extends Repository implements ModelRepositoryInterface
{
    /**
     * @return class-string<Model>
     */
    protected function getModelClass(): string
    {
        return Model::class;
    }
}

<?php

namespace Meritum\ModelFactory\Test\Fixtures;

use Meritum\Database\Model;

final class Widget extends Model
{
    protected string $table = 'widgets';

    protected string $primaryKey = 'id';

    protected string $primaryKeyType = 'int';

    protected bool $incrementing = true;

    protected bool $timestamps = false;
}

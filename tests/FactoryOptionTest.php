<?php

namespace Meritum\ModelFactory\Test;

use PHPUnit\Framework\TestCase;
use Meritum\ModelFactory\FactoryOption;

final class FactoryOptionTest extends TestCase
{
    public function test_definition_tag_value(): void
    {
        $this->assertSame('model.factory.definitions', FactoryOption::DefinitionTag->value);
    }
}

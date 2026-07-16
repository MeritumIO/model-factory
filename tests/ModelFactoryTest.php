<?php

namespace Meritum\ModelFactory\Test;

use Faker\Factory;
use PHPUnit\Framework\TestCase;
use Meritum\ModelFactory\ModelFactory;
use Meritum\ModelFactory\Test\Fixtures\Widget;
use Meritum\ModelFactory\Test\Fixtures\WidgetDefinition;
use Meritum\ModelFactory\Test\Fixtures\SpyModelRepository;

final class ModelFactoryTest extends TestCase
{
    private function definition(): WidgetDefinition
    {
        return new WidgetDefinition(Factory::create());
    }

    public function test_make_builds_a_model_from_its_definition(): void
    {
        $factory = new ModelFactory(new SpyModelRepository(), $this->definition());

        $widget = $factory->make(Widget::class);

        $this->assertInstanceOf(Widget::class, $widget);
        $this->assertTrue($widget->isNew());
    }

    public function test_make_does_not_persist(): void
    {
        $repository = new SpyModelRepository();
        $factory    = new ModelFactory($repository, $this->definition());

        $factory->make(Widget::class);

        $this->assertSame([], $repository->saved);
    }

    public function test_make_overrides_the_definition_with_given_attributes(): void
    {
        $factory = new ModelFactory(new SpyModelRepository(), $this->definition());

        $widget = $factory->make(Widget::class, ['name' => 'explicit-name']);

        $this->assertSame('explicit-name', $widget->toArray()['name']);
    }

    public function test_make_throws_when_no_definition_is_registered_for_the_class(): void
    {
        $factory = new ModelFactory(new SpyModelRepository());

        $this->expectException(\RuntimeException::class);

        $factory->make(Widget::class);
    }

    public function test_create_persists_the_built_model(): void
    {
        $repository = new SpyModelRepository();
        $factory    = new ModelFactory($repository, $this->definition());

        $widget = $factory->create(Widget::class);

        $this->assertCount(1, $repository->saved);
        $this->assertSame($widget, $repository->saved[0]);
    }

    public function test_create_returns_the_model_regardless_of_the_save_result(): void
    {
        $repository = new SpyModelRepository(result: false);
        $factory    = new ModelFactory($repository, $this->definition());

        $widget = $factory->create(Widget::class);

        $this->assertInstanceOf(Widget::class, $widget);
    }

    public function test_collection_builds_the_given_count_without_persisting(): void
    {
        $repository = new SpyModelRepository();
        $factory    = new ModelFactory($repository, $this->definition());

        $collection = $factory->collection(3, Widget::class, [], false);

        $this->assertCount(3, $collection);
        $this->assertSame([], $repository->saved);
    }

    public function test_collection_keys_unpersisted_models_by_index(): void
    {
        $factory = new ModelFactory(new SpyModelRepository(), $this->definition());

        $collection = $factory->collection(3, Widget::class, [], false);

        $this->assertSame([0, 1, 2], array_keys($collection->all()));
    }

    public function test_collection_persists_each_model_when_requested(): void
    {
        $repository = new SpyModelRepository();
        $factory    = new ModelFactory($repository, $this->definition());

        $collection = $factory->collection(3, Widget::class);

        $this->assertCount(3, $collection);
        $this->assertCount(3, $repository->saved);
    }

    public function test_collection_keys_persisted_models_by_primary_key(): void
    {
        $factory = new ModelFactory(new SpyModelRepository(), $this->definition());

        $collection = $factory->collection(3, Widget::class);

        $this->assertSame([1, 2, 3], array_keys($collection->all()));
    }
}

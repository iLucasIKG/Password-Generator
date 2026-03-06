<?php
class GeneratorFactory
{
    public static function create(string $type): GeneratorStrategy
    {
        return match ($type) {
            'strong' => new StrongStrategy(),
            default => new RandomStrategy()
        };
    }
}
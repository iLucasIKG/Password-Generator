<?php
interface GeneratorStrategy
{
    public function generate(int $length): string;
}
?>
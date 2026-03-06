<?php

$generator = GeneratorFactory::create('random');

$password = $generator->generate(12);

echo "Generated password: $password";
?>
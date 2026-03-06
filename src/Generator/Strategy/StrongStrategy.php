<?php
class StrongStrategy implements GeneratorStrategy
{
    private string $chars =
        'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';

    public function generate(int $length): string
    {
        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= $this->chars[random_int(0, strlen($this->chars) - 1)];
        }

        return $password;
    }
}
?>
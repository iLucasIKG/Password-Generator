<?php
class PasswordStrengthChecker
{
    public static function check(string $password): string
    {
        $score = 0;

        // Revisa la longitud de la contraseña
        if (preg_match('/[A-Z]/', $password)) $score++;
        if (preg_match('/[a-z]/', $password)) $score++;
        if (preg_match('/[0-9]/', $password)) $score++;
        if (preg_match('/[^a-zA-Z0-9]/', $password)) $score++;

        return match (true) {
            $score <= 1 => 'weak',
            $score <= 3 => 'medium',
            default => 'strong'
        };
    }
}

?>
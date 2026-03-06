<?php 
final class RandomStrategy implements GeneratorStrategy
{   
    //Definimos los caracteres que se puedan usar en la contraseña, incluyendo letras mayúsculas, minúsculas y números.
    private const CHARACTERS = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    public function generate(int $length): string
    {
        //Generamos una contraseña aleatoria utilizando la función rand() para seleccionar caracteres de la cadena definida anteriormente.
        $charactersLength = strlen(self::CHARACTERS);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= self::CHARACTERS[rand(0, $charactersLength - 1)];
        }
        //Devolvemos la contraseña generada.
        return $randomString; 
    }

}
?>
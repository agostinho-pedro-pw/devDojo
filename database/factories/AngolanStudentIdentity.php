<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use InvalidArgumentException;

class AngolanStudentIdentity
{
    /**
     * @return array{
     *     fullName: string,
     *     gender: string,
     *     email: string,
     *     phone: string,
     *     idCard: string,
     *     fatherName: string,
     *     motherName: string
     * }
     */
    public static function forSequence(int $sequence): array
    {
        if ($sequence < 1 || $sequence > 999) {
            throw new InvalidArgumentException('A sequência de identidade deve estar entre 1 e 999.');
        }

        $givenNames = [
            'Francisco' => 'Masculino',
            'Maria' => 'Feminino',
            'João' => 'Masculino',
            'Ana' => 'Feminino',
            'Manuel' => 'Masculino',
            'Rosa' => 'Feminino',
            'António' => 'Masculino',
            'Teresa' => 'Feminino',
            'Pedro' => 'Masculino',
            'Isabel' => 'Feminino',
            'Domingos' => 'Masculino',
            'Carla' => 'Feminino',
            'Paulo' => 'Masculino',
            'Joana' => 'Feminino',
            'José' => 'Masculino',
            'Amélia' => 'Feminino',
            'Luís' => 'Masculino',
            'Luzia' => 'Feminino',
            'Agostinho' => 'Masculino',
            'Conceição' => 'Feminino',
        ];
        $surnames = [
            'Afonso',
            'Manuel',
            'Domingos',
            'António',
            'Joaquim',
            'Baptista',
            'Mateus',
            'Pedro',
            'Bernardo',
            'Sebastião',
            'Francisco',
            'Costa',
            'Mendes',
            'Neto',
            'Paulo',
            'João',
            'Miguel',
            'Tavares',
            'Gomes',
            'Silva',
        ];

        $index = $sequence - 1;
        $givenName = array_keys($givenNames)[$index % count($givenNames)];
        $surnameIndex = intdiv($index, count($givenNames)) % count($surnames);
        $surnameBlock = intdiv($index, count($givenNames) * count($surnames));
        $surnameOffset = (($index % count($givenNames) + $surnameBlock * 7) % (count($surnames) - 1)) + 1;
        $secondSurnameIndex = ($surnameIndex + $surnameOffset) % count($surnames);
        $surname = $surnames[$secondSurnameIndex];
        $fullName = implode(' ', [
            $givenName,
            $surnames[$surnameIndex],
            $surname,
        ]);

        return [
            'fullName' => $fullName,
            'gender' => $givenNames[$givenName],
            'email' => Str::slug($fullName, '.').sprintf('%03d', $sequence).'@sgschool.test',
            'phone' => sprintf('9%08d', $sequence),
            'idCard' => sprintf('%09dLA%03d', 100000000 + $sequence, $sequence),
            'fatherName' => ($surname === 'Manuel' ? 'João' : 'Manuel').' '.$surname,
            'motherName' => 'Maria '.$surname,
        ];
    }

    /**
     * @return array{
     *     fullName: string,
     *     gender: string,
     *     email: string,
     *     phone: string,
     *     idCard: string,
     *     fatherName: string,
     *     motherName: string
     * }
     */
    public static function random(): array
    {
        return self::forSequence(fake()->unique()->numberBetween(1, 999));
    }
}

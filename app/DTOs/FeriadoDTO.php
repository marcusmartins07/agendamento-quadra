<?php

namespace App\DTOs;

class FeriadoDTO
{
    public function __construct(
        public readonly string $date,
        public readonly string $name,
        public readonly string $weekday,
    ) {
    }

    public static function fromApi(array $feriado): self
    {
        return new self(
            date: $feriado['date'],
            name: $feriado['name'],
            weekday: $feriado['weekday'],
        );
    }
}

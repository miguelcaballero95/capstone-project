<?php

declare(strict_types=1);

namespace App;

enum OntarioCity: string
{
    case TORONTO = 'toronto';
    case OTTAWA = 'ottawa';
    case MISSISSAUGA = 'mississauga';
    case BRAMPTON = 'brampton';
    case HAMILTON = 'hamilton';
    case LONDON = 'london';
    case MARKHAM = 'markham';
    case VAUGHAN = 'vaughan';
    case KITCHENER = 'kitchener';
    case WINDSOR = 'windsor';
    case OAKVILLE = 'oakville';
    case WATERLOO = 'waterloo';
    case BURLINGTON = 'burlington';
    case NIAGARA_FALLS = 'niagara_falls';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::TORONTO => 'Toronto',
            self::OTTAWA => 'Ottawa',
            self::MISSISSAUGA => 'Mississauga',
            self::BRAMPTON => 'Brampton',
            self::HAMILTON => 'Hamilton',
            self::LONDON => 'London',
            self::MARKHAM => 'Markham',
            self::VAUGHAN => 'Vaughan',
            self::KITCHENER => 'Kitchener',
            self::WINDSOR => 'Windsor',
            self::OAKVILLE => 'Oakville',
            self::WATERLOO => 'Waterloo',
            self::BURLINGTON => 'Burlington',
            self::NIAGARA_FALLS => 'Niagara Falls',
            self::OTHER => 'Other',
        };
    }

    public static function getArray(): mixed
    {
        return array_map(fn (OntarioCity $city) => [
            'value' => $city->value,
            'label' => $city->label(),
        ], self::cases());
    }
}

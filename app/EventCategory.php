<?php

declare(strict_types=1);

namespace App;

enum EventCategory: string
{
    case FOOD_BEVERAGE = 'food-beverage';
    case ARTS_CRAFTS = 'arts-crafts';
    case MUSIC_ENTERTAINMENT = 'music-entertainment';
    case CLOTHING_ACCESSORIES = 'clothing-accessories';
    case HOME_DECOR = 'home-decor';
    case HEALTH_BEAUTY = 'health-beauty';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::FOOD_BEVERAGE => 'Food & Beverage',
            self::ARTS_CRAFTS => 'Arts & Crafts',
            self::MUSIC_ENTERTAINMENT => 'Music & Entertainment',
            self::CLOTHING_ACCESSORIES => 'Clothing & Accessories',
            self::HOME_DECOR => 'Home & Decor',
            self::HEALTH_BEAUTY => 'Health & Beauty',
            self::OTHER => 'Other',
        };
    }

    public static function getArray(): mixed
    {
        return array_map(fn (EventCategory $category) => [
            'value' => $category->value,
            'label' => $category->label(),
        ], self::cases());
    }
}

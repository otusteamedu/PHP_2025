<?php
declare(strict_types=1);

use App\Cooking\Cooker;
use App\Cooking\CookerInterface;
use App\Cooking\CookerProxy;
use App\Cuisine\ClassicFastFoodFactory;
use App\Cuisine\FastFoodFactoryInterface;
use App\Cuisine\HalalFastFoodFactory;
use App\Cuisine\KosherFastFoodFactory;
use App\Cuisine\VeganFastFoodFactory;
use App\Notification\ClientNotifier;
use App\Notification\KitchenDisplay;
use Psr\Container\ContainerInterface;
use App\Menu\Burger\CheeseburgerStrategy;
use App\Menu\Burger\FarmBurgerStrategy;
use App\Menu\Burger\HamburgerStrategy;
use App\Menu\Burger\SpicyBurgerStrategy;
use App\Menu\Hotdog\ClassicHotdogStrategy;
use App\Menu\Hotdog\DanishHotdogStrategy;
use App\Menu\Hotdog\MexicanHotdogStrategy;
use App\Menu\Sandwich\ClubSandwichStrategy;
use App\Menu\Sandwich\RusticSandwichStrategy;
use App\Menu\Sandwich\SpicySandwichStrategy;

use function DI\autowire;
use function DI\factory;
use function DI\get;

return [
    // Кухня точки. index.php может переопределить её аргументом: php index.php kosher
    'cuisine' => 'classic',

    'cuisines' => [
        'classic' => ClassicFastFoodFactory::class,
        'halal' => HalalFastFoodFactory::class,
        'kosher' => KosherFastFoodFactory::class,
        'vegan' => VeganFastFoodFactory::class,
    ],

    FastFoodFactoryInterface::class => factory(
        fn (ContainerInterface $c) => $c->get($c->get('cuisines')[$c->get('cuisine')]),
    ),

    // Клиентский код получает прокси и не знает, что внутри настоящий повар.
    CookerInterface::class => autowire(CookerProxy::class)
        ->constructorParameter('cooker', get(Cooker::class)),

    'observers' => [
        get(ClientNotifier::class),
        get(KitchenDisplay::class),
    ],

    // Меню: код позиции => стратегия.
    'menu' => [
        'hamburger' => get(HamburgerStrategy::class),
        'cheeseburger' => get(CheeseburgerStrategy::class),
        'farm-burger' => get(FarmBurgerStrategy::class),
        'spicy-burger' => get(SpicyBurgerStrategy::class),

        'classic-hotdog' => get(ClassicHotdogStrategy::class),
        'danish-hotdog' => get(DanishHotdogStrategy::class),
        'mexican-hotdog' => get(MexicanHotdogStrategy::class),

        'club-sandwich' => get(ClubSandwichStrategy::class),
        'rustic-sandwich' => get(RusticSandwichStrategy::class),
        'spicy-sandwich' => get(SpicySandwichStrategy::class),
    ],
];

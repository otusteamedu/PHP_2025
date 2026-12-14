<?php
declare(strict_types=1);

use App\Cooking\CookerInterface;
use App\Cooking\DishUtilizedException;
use App\Cooking\OrderRejectedException;
use App\Cuisine\FastFoodFactoryInterface;
use App\Ingredient\ToppingEnum;
use App\Order\Order;
use App\Order\ToppingCustomization;
use DI\ContainerBuilder;

require __DIR__ . '/vendor/autoload.php';

$builder = (new ContainerBuilder())->addDefinitions(__DIR__ . '/config/di.php');

if (isset($argv[1])) {
    $builder->addDefinitions(['cuisine' => $argv[1]]);
}

$container = $builder->build();

if (!array_key_exists($container->get('cuisine'), $container->get('cuisines'))) {
    fwrite(STDERR, sprintf("Неизвестная кухня. Доступны: %s\n", implode(', ', array_keys($container->get('cuisines')))));
    exit(1);
}

$cuisine = $container->get(FastFoodFactoryInterface::class);

$cooker = $container->get(CookerInterface::class);
$menu = $container->get('menu');
$observers = $container->get('observers');

printf("=== Меню (кухня: %s) ===\n", $container->get('cuisine'));
foreach ($menu as $strategy) {
    $recipe = $strategy->getRecipe();
    $available = array_all($recipe, fn (ToppingEnum $topping) => $cuisine->allowsTopping($topping));

    printf(
        "%s %s%s\n",
        mb_str_pad($strategy->getName(), 22),
        implode(', ', array_map(fn (ToppingEnum $topping) => $topping->value, $recipe)),
        $available ? '' : '  [нет на этой кухне]',
    );
}
echo "\n";

$requests = [
    ['cheeseburger', ToppingCustomization::none()],
    ['farm-burger', ToppingCustomization::none()->remove(ToppingEnum::Tomato)->add(ToppingEnum::Cucumber)],
    ['mexican-hotdog', ToppingCustomization::none()->remove(ToppingEnum::Jalapeno)],
    ['danish-hotdog', ToppingCustomization::none()->add(ToppingEnum::Mayonnaise)],
];

foreach ($requests as [$code, $customization]) {
    $order = new Order($menu[$code], $customization);

    foreach ($observers as $observer) {
        $order->attach($observer);
    }

    try {
        $dish = $cooker->cook($order);

        printf(
            "Выдано: %s — %s, %.2f руб.\n\n",
            $order->getStrategy()->getName(),
            implode(', ', $dish->getIngredients()),
            $dish->getPrice(),
        );
    } catch (OrderRejectedException $e) {
        printf("Отклонено: %s\n\n", $e->getMessage());
    } catch (DishUtilizedException $e) {
        printf("Отказ: %s\n\n", $e->getMessage());
    }
}

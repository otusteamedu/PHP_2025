<?php
declare(strict_types=1);

namespace App\Order;

enum CookingStatusEnum: string
{
    case Accepted = 'принят';

    case Rejected = 'отклонён';

    case Cooking = 'готовится';

    case Ready = 'готов';

    case Utilized = 'утилизирован';
}

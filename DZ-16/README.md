# Анализ кода CRM оконной компании

Проект — `okna-erp`, оконная система, создание лидов через Ваззап. Рассмотрены три изменения рабочего кода:
единое правило поиска телефона, разделение локальной работы с контактами
и внешней синхронизации, устранение дублирования создания контакта с телефоном.

## Изменения

| Файл | Что искать | Какое улучшение показывает |
| --- | --- | --- |
| [01-phone-search.patch](01-phone-search.patch) | `lookupPattern`, два метода `findContact` | Одно правило сопоставления телефонных номеров для двух сервисов |
| [02-wazzup-manager.patch](02-wazzup-manager.patch) | Удаление `ensureUser`, `ContactPhone::create`; новый `findOrCreateByChats` | Реальное удаление прежних обязанностей и дублей из менеджера |
| [03-wazzup-contact-factory.patch](03-wazzup-contact-factory.patch) | `create`, `attachPhone`, `createForChats` | Единая реализация создания контакта и его телефона |
| [04-wazzup-contact-repository.patch](04-wazzup-contact-repository.patch) | `findContactByChat`, `contactByBinding` | Отдельный владелец запросов поиска контакта |
| [05-wazzup-cabinet-sync.patch](05-wazzup-cabinet-sync.patch) | `ensureUser` | Отдельный владелец синхронизации с внешним API |

Файл 02 больше остальных: в нём сохранён полный diff менеджера, чтобы можно
было увидеть, что прежняя реализация действительно удалена. Для быстрого
просмотра достаточно найти перечисленные методы.

## 1 Общее правило поиска телефона


### Проблема

В `RoistatService::findContact()` и `SiteFormService::findContact()`
сервисы самостоятельно определяли, как сравнивать телефон с сохранёнными
номерами. В обоих использовалось точное сравнение:

```php
$query->where('phone', $phone);
```

При этом `SiteFormService` дополнительно очищал номер локальным кодом:

```php
preg_match_all('!\d+!', $phone, $matches);
if (!empty($matches) && !empty($matches[0])) {
    $phone = implode('', $matches[0]);
}
```

Правило подготовки номера и сопоставления его с историческими форматами
не имело общего владельца. Если сервисы готовят номер по-разному, точное
сравнение одной и той же колонки может давать разные результаты.

### Исправление

В `PhoneHelper` добавлено общее построение шаблона поиска:

```php
public static function lookupPattern(string $phone): ?string
{
    $last10 = self::last10($phone);

    return $last10 === '' ? null : implode('[^0-9]*', str_split($last10)) . '[^0-9]*$';
}
```

В обоих сервисах вызов подготовки поиска теперь идёт через `lookupPattern()`:

```php
$pattern = PhoneHelper::lookupPattern((string) $phone);
```

Это фрагмент из `RoistatService`; в `SiteFormService` аргумент уже имеет тип
`string`, поэтому приведения нет. В обоих запросах используется:

```php
$query->where('phone', 'REGEXP', $pattern);
```

### Почему это улучшение

У правила сопоставления номера появился один владелец — `PhoneHelper`.

Коммит также исправляет поведение: сравнение по полному значению заменено на
сопоставление последних десяти цифр с допустимыми разделителями. Например,
`79991234567` и `+7 (999) 123-45-67` перестают различаться только из-за оформления.
Это поддержка российских номеров по принятому в проекте правилу.

## 2 Разделение работы с контактами и внешним API

К этому примеру относятся patch-файлы 02–05.

### Проблема

До изменения один `WazzupContactManager`:

- искал контакты в БД — `findContactByChat()`;
- создавал контакт и телефон — `findOrCreateFromChat()`, `createOrFindContact()`;
- регистрировал пользователя во внешней системе — `ensureUser()`.

Локальная схема поиска и протокол внешнего API — независимые причины изменения
одного класса. Это конкретное нарушение SRP.

### Исправление

После изменения запросы поиска находятся в `WazzupContactRepository`, создание
контактов — в `WazzupContactFactory`, а регистрация пользователя — в
`WazzupCabinetSync`. Менеджер координирует сценарии поиска или создания.

Особенно нагляден `ensureUser()`: метод удалён из менеджера в patch 02
и добавлен в `WazzupCabinetSync` в patch 05. Полный текст метода до и после
побайтно одинаков. В обоих вариантах сохранена, например, эта обработка ошибки:

```php
} catch (\RuntimeException $e) {
    if (stripos($e->getMessage(), 'DUPLICATE_PHONE_NUMBER') === false
        && stripos($e->getMessage(), 'already exists') === false
    ) {
        throw $e;
    }
    unset($payload['phone']);
    $this->client->request('POST', '/users', [$payload]);
}
```

Следовательно, доказуемо изменено размещение ответственности, а не только
название класса. Формат `/users` теперь изменяется в классе синхронизации,
не требуя изменения этого метода в менеджере контактов.

## 3 Устранение дублирования создания контакта

Та же переработка Wazzup, patch-файлы 02 и 03. Это отдельное улучшение по DRY.

### До

В `findOrCreateFromChat()` менеджера:

```php
$contact = Contact::create([
    'name' => $name !== '' ? $name : ('Wazzup ' . $chatId),
]);
if ($normalizedPhone !== '') {
    ContactPhone::create([
        'contact_id' => $contact->id,
        'phone' => $normalizedPhone,
        'is_main' => 1,
    ]);
}
```

В `createOrFindContact()` того же менеджера:

```php
$contact = Contact::create([
    'name' => $payload->name() !== '' ? $payload->name() : ('Wazzup ' . $label),
]);
if ($phone !== '') {
    ContactPhone::create([
        'contact_id' => $contact->id,
        'phone' => $phone,
        'is_main' => 1,
    ]);
}
```

Различаются исходные данные, но знание «создать контакт и добавить непустой
телефон как основной» записано дважды.

### После

В `WazzupContactFactory`:

```php
public function create(string $name, string $phone = ''): Contact
{
    $contact = Contact::create(['name' => $name]);
    if ($phone !== '') {
        $this->attachPhone($contact, $phone);
    }

    return $contact;
}
```

```php
private function attachPhone(Contact $contact, string $normalizedPhone): void
{
    ContactPhone::create([
        'contact_id' => $contact->id,
        'phone' => $normalizedPhone,
        'is_main' => 1,
    ]);
}
```

Оба сценария теперь используют общий `findOrCreateByChats()`, который после
неудачного поиска вызывает `createForChats()` фабрики, а тот — общий `create()`.
Это видно по полным методам в patch 02 и 03. Менять поля основной телефонной
записи для этих сценариев теперь нужно в одном месте.

## UML до

```mermaid
classDiagram
    class SiteFormService
    class RoistatService
    class WazzupContactManager {
        findContactByChat()
        findOrCreateFromChat()
        createOrFindContact()
        ensureUser()
    }
    class Contact
    class ContactPhone
    class WazzupClient
    SiteFormService --> Contact : собственное сопоставление телефона
    RoistatService --> Contact : собственное сопоставление телефона
    WazzupContactManager --> Contact : поиск и создание
    WazzupContactManager --> ContactPhone : создание телефона
    WazzupContactManager --> WazzupClient : регистрация пользователя
```

## UML после

```mermaid
classDiagram
    class SiteFormService
    class RoistatService
    class PhoneHelper {
        lookupPattern()
    }
    class WazzupContactManager
    class WazzupContactRepository
    class WazzupContactFactory
    class WazzupCabinetSync
    class Contact
    class ContactPhone
    class WazzupClient
    SiteFormService --> PhoneHelper : шаблон поиска
    RoistatService --> PhoneHelper : шаблон поиска
    SiteFormService --> Contact : выбор контакта
    RoistatService --> Contact : выбор контакта
    WazzupContactManager --> WazzupContactRepository : поиск
    WazzupContactManager --> WazzupContactFactory : создание
    WazzupContactRepository --> Contact : чтение
    WazzupContactFactory --> Contact : создание
    WazzupContactFactory --> ContactPhone : создание телефона
    WazzupCabinetSync --> WazzupClient : запросы к кабинету
```

Каждый patch содержит строки кода до и после.
Файлы 02–05 показывают одну переработку Wazzup, разделённую по файлам.
Файл 01 показывает отдельное изменение поиска телефона: это не последовательный набор миграций,
который нужно применять к текущему учебному репозиторию.

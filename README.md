# Dr.Slon Map

Плагин WordPress: карта на странице грузится только после клика. До этого нет ни iframe, ни скрипта карт, поэтому сторонние cookie не ставятся и IP посетителя никуда не уходит. Есть блок Гутенберга, шорткод и экран настроек.

Настройки: **Настройки → Dr.Slon Map**. Каталожная страница для ревью описана в `readme.txt`.

## Установка

Скопируйте папку `dr-slon-map` в `wp-content/plugins/` и включите плагин. Либо поставьте zip из каталога.

## Использование

Блок «Dr.Slon Map» в редакторе, либо шорткод:

```
[dr_slon_map src="https://yandex.ru/map-widget/v1/?um=..." height="400"]
```

Устаревший алиас теперь `[dr_slon_map_legacy]`. Он рисует тот же плейсхолдер и читает URL из строки `iframe` или из атрибута `src`.

## Хуки

* `dr_slon_map_args`: правка аргументов перед рендером.
* `dr_slon_map_safe_url`: правка или запрет итогового URL (пустая строка блокирует карту).

## Сборка

```bash
composer install
composer phpcs
bash bin/build-zip.sh
```

В zip не входят `.git`, `.wordpress-org`, `vendor`, `tests` и файлы для phpcs. Картинки каталога лежат в `.wordpress-org/`.

Рабочий slug: `dr-slon-map`. Перед отправкой в каталог WordPress.org slug нужно подтвердить.

Лицензия: GPLv2 or later.

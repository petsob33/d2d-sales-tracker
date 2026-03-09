# Konfigurace pro podadresář

Aplikace je připravena pro provoz v podadresáři `/sales` na serveru.

## Nastavení BASE_PATH

Všechny cesty jsou konfigurovány v souboru `config/paths.php`.

### Pro podadresář `/sales`:

Soubor `config/paths.php` obsahuje:
```php
define('BASE_PATH', '/sales');
```

### Pro jiný podadresář:

Pokud je aplikace v jiném podadresáři (např. `/moje-aplikace`), změňte:
```php
define('BASE_PATH', '/moje-aplikace');
```

### Pro kořenový adresář:

Pokud je aplikace přímo v kořenovém adresáři webu, změňte na:
```php
define('BASE_PATH', '');
```

## Co bylo upraveno:

- Všechny absolutní cesty (`/api/`, `/assets/`, atd.) nyní používají `BASE_PATH`
- Navigační odkazy používají `base_path()` funkci
- JavaScript soubory používají `BASE_PATH` konstantu
- API volání automaticky používají správnou cestu
- Redirecty v PHP používají `base_path()`

## Ověření:

Po nasazení na server zkontrolujte:
1. Otevřete `http://vas-server.cz/sales/login.php`
2. Přihlaste se
3. Zkontrolujte, že všechny odkazy a obrázky fungují
4. Ověřte, že API volání fungují správně

## Poznámka:

Pokud změníte `BASE_PATH`, není potřeba měnit nic jiného - všechny cesty se automaticky aktualizují.

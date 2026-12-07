# Gilded Rose — PHP

Kata de refactoring **Gilded Rose** implémentée en PHP.

## Règles métier implémentées

- Chaque jour, `sellIn` diminue de 1 (sauf Sulfuras) et `quality` évolue selon les règles ci-dessous.
- **Objet normal** : `quality` -1 par jour, **-2 par jour** une fois `sellIn < 0`, jamais sous 0.
- **Aged Brie** : +1 par jour, +2 par jour après péremption, plafond 50.
- **Sulfuras** : qualité 80 et `sellIn` jamais modifiés.
- **Backstage passes** : +1, +2 s'il reste 10 jours ou moins, +3 s'il reste 5 jours ou moins, qualité **0** après le concert (`sellIn < 0`).
- **Conjured** *(nouveau)* : dégrade **deux fois plus vite** qu'un objet normal (-2 par jour, -4 après péremption), plancher 0. Concerne tout item dont le nom commence par `Conjured`.

## Implémentation

Fichier `src/GildedRose.php` :

- `Item` (`src/Item.php`) — classe **inchangée** (contrainte de la kata).
- `GildedRose.updateQuality()` — dispatch par nom d'item vers une méthode dédiée :
  - `updateNormalItem` / `updateAgedBrie` / `updateBackstagePasses` / `updateConjuredItem`
  - `Sulfuras` est ignoré (légendaire, jamais modifié).
- Helpers partagés : `increaseQuality` (plafond 50) et `decreaseQuality` (plancher 0),
  seuls endroits où les bornes de `quality` sont définies.

## Tests

```sh
composer install    # dépendances
composer tests      # PHPUnit : 20 tests
composer phpstan    # analyse statique (level max)
composer check-cs   # vérification de style (PSR-12)
```

| Fichier | Rôle |
|---|---|
| `tests/GildedRoseTest.php` | Tests de **caractérisation** du comportement initial (protègent chaque refactoring) |
| `tests/ConjuredTest.php` | Comportement **Conjured** (nouvelle fonctionnalité) |
| `tests/ApprovalTest.php` | **Golden master** 30 jours (ApprovalTests) |
| `fixtures/texttest_fixture.php` | Fixture TextTest / golden master |

Lancer la fixture golden master :

```sh
php fixtures/texttest_fixture.php 10
```

## Historique des commits

| # | Commit | Contenu |
|---|--------|---------|
| 1 | `chore: import original PHP implementation` | Code original |
| 2 | `test: add characterization tests` | Protection du comportement initial + golden master approvals |
| 3 | `refactor: improve variable and method names` | Constantes de noms, comparaisons strictes |
| 4 | `refactor: simplify quality update logic` | Gardes (`continue`, `elseif`), conditions aplaties |
| 5 | `refactor: extract item update methods` | Une méthode par type d'item |
| 6 | `refactor: remove duplicated quality rules` | Helpers `increaseQuality` / `decreaseQuality` |
| 7 | `feat: add conjured item support` | Règle Conjured + golden master mis à jour |
| 8 | `test: cover conjured item behavior` | Tests dédiés Conjured |
| 9 | `docs: document implementation and tests` | Cette documentation |

## Prérequis

- PHP 8.0+
- [Composer](https://getcomposer.org)

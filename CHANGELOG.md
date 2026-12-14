# Changelog

## 1.0.0-alpha2

- `pluginAttributes`: only report annotations that have an attribute
  equivalent, found as `Attribute\{Name}` next to one of the plugin's parent
  classes or at the root of their extension. Contrib annotations without an
  attribute are no longer reported.
- `pluginAttributes`: report every converted annotation on a class, not only
  the first one, and no longer require the class to be in a `Plugin`
  namespace.
- New `pluginAttributes.additionalEnforced` parameter to report annotations
  whose attribute cannot be detected.

## 1.0.0-alpha1

First public release.

- PHPCS standard `DrupheusCs`: Coder's Drupal and DrupalPractice standards
  plus sniffs for the coding standards rules Coder does not enforce.
- PHPStan extension: deprecation checks, native types, naming, PSR-4
  locations, and the extras for autowiring, class hooks, plugin attributes,
  constructor promotion, typed properties and variable case.
- Rector configuration with drupal-rector, plus `convert-hooks` and
  `promote` commands.
- Twig-CS-Fixer, ESLint, Stylelint and CSpell with core's configuration.
- `drupheus-cs` command: `init`, `check`, `fix`, `autowire`,
  `convert-hooks`, `promote`.

Known limitations:

- The Twig, ESLint and Stylelint steps of `drupheus-cs fix` are untested.
- Twig-CS-Fixer has only been tested with the fallback configuration used
  below Drupal 11.5.
- Rule names, identifiers and parameters may still change before 1.0.0.

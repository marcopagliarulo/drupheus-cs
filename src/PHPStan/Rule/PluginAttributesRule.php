<?php

declare(strict_types=1);

namespace DrupheusCs\PHPStan\Rule;

use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports plugins still declared with a docblock annotation.
 *
 * An annotation is reported when an attribute class with the same short name
 * exists next to one of the plugin's parent classes, or at the root of their
 * extension:
 *
 * - {parent namespace}\Attribute\{Name}, such as
 *   Drupal\Core\Block\Attribute\Block for BlockBase.
 * - {vendor}\{extension}\Attribute\{Name}, such as
 *   Drupal\migrate\Attribute\MigrateSource for SourcePluginBase.
 *
 * Annotations without an attribute equivalent, such as those of contrib
 * plugin types that have not been converted, are ignored unless listed in
 * $additionalEnforced.
 *
 * @implements \PHPStan\Rules\Rule<\PHPStan\Node\InClassNode>
 */
final class PluginAttributesRule implements Rule {

  /**
   * Constructs a PluginAttributesRule object.
   *
   * @param \PHPStan\Reflection\ReflectionProvider $reflectionProvider
   *   The reflection provider.
   * @param list<string> $additionalEnforced
   *   Annotation names to report even without a detectable attribute.
   */
  public function __construct(
    private readonly ReflectionProvider $reflectionProvider,
    private readonly array $additionalEnforced = [],
  ) {}

  /**
   * {@inheritdoc}
   */
  public function getNodeType(): string {
    return InClassNode::class;
  }

  /**
   * {@inheritdoc}
   */
  public function processNode(Node $node, Scope $scope): array {
    $class = $node->getClassReflection();
    $comment = $node->getOriginalNode()->getDocComment()?->getText() ?? '';
    if (preg_match_all('/^\s*\*\s*@([A-Z]\w+)\s*(?:\(|$)/m', $comment, $matches) === 0) {
      return [];
    }

    $parents = $class->getParentClassesNames();
    $errors = [];
    foreach (array_unique($matches[1]) as $annotation) {
      if (!in_array($annotation, $this->additionalEnforced, TRUE) && !$this->hasAttribute($annotation, $parents)) {
        continue;
      }
      $errors[] = RuleErrorBuilder::message(sprintf('Plugin %s uses the @%s annotation: use the #[%s] attribute instead.', $class->getName(), $annotation, $annotation))
        ->identifier('drupheusCs.pluginAttributes.annotation')
        ->line($node->getOriginalNode()->getStartLine())
        ->build();
    }
    return $errors;
  }

  /**
   * Checks whether an attribute replaces an annotation.
   *
   * @param string $annotation
   *   The annotation short name.
   * @param list<string> $parents
   *   The parent class names of the plugin.
   *
   * @return bool
   *   TRUE when an attribute class with the same name exists.
   */
  private function hasAttribute(string $annotation, array $parents): bool {
    foreach ($parents as $parent) {
      $parts = explode('\\', $parent);
      $candidates = [implode('\\', array_slice($parts, 0, -1)) . '\\Attribute\\' . $annotation];
      if (count($parts) > 2) {
        $candidates[] = $parts[0] . '\\' . $parts[1] . '\\Attribute\\' . $annotation;
      }
      foreach ($candidates as $candidate) {
        if ($this->reflectionProvider->hasClass($candidate)) {
          return TRUE;
        }
      }
    }
    return FALSE;
  }

}

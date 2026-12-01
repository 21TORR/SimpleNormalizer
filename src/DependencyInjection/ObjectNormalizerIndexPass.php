<?php declare(strict_types=1);

namespace Torr\SimpleNormalizer\DependencyInjection;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Exception\InvalidArgumentException;
use Torr\SimpleNormalizer\Normalizer\SimpleObjectNormalizerInterface;

/**
 * Adds the normalized type as index attribute to all tagged object normalizers.
 *
 * @internal
 */
final class ObjectNormalizerIndexPass implements CompilerPassInterface
{
	public const string TAG = "torr.normalizer.simple-object-normalizer";
	public const string INDEX_ATTRIBUTE = "normalized_type";

	/**
	 * @inheritDoc
	 */
	public function process (ContainerBuilder $container) : void
	{
		foreach ($container->findTaggedServiceIds(self::TAG) as $serviceId => $tags)
		{
			$definition = $container->getDefinition($serviceId);
			$class = $container->getParameterBag()->resolveValue($definition->getClass() ?? $serviceId);
			$reflection = \is_string($class) ? $container->getReflectionClass($class, false) : null;

			if (null === $reflection || !$reflection->implementsInterface(SimpleObjectNormalizerInterface::class))
			{
				throw new InvalidArgumentException(\sprintf(
					"Service '%s' tagged with '%s' must implement %s.",
					$serviceId,
					self::TAG,
					SimpleObjectNormalizerInterface::class,
				));
			}

			/** @var class-string<SimpleObjectNormalizerInterface> $normalizerClass */
			$normalizerClass = $reflection->getName();
			$type = $normalizerClass::getNormalizedType();

			$definition->clearTag(self::TAG);

			foreach ($tags as $attributes)
			{
				$attributes[self::INDEX_ATTRIBUTE] ??= $type;
				$definition->addTag(self::TAG, $attributes);
			}
		}
	}
}

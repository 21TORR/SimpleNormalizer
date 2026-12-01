<?php declare(strict_types=1);

namespace Torr\SimpleNormalizer;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use Torr\BundleHelpers\Bundle\BundleExtension;
use Torr\BundleHelpers\DependencyInjection\TagIndexFromStaticMethodPass;
use Torr\SimpleNormalizer\Normalizer\SimpleNormalizer;
use Torr\SimpleNormalizer\Normalizer\SimpleObjectNormalizerInterface;

final class SimpleNormalizerBundle extends Bundle
{
	/**
	 * @inheritDoc
	 */
	public function getContainerExtension () : ExtensionInterface
	{
		return new BundleExtension($this);
	}

	/**
	 * @inheritDoc
	 */
	public function build (ContainerBuilder $container) : void
	{
		$container->registerForAutoconfiguration(SimpleObjectNormalizerInterface::class)
			->addTag(SimpleNormalizer::DI_TAG);

		$container->addCompilerPass(new TagIndexFromStaticMethodPass(
			tag: SimpleNormalizer::DI_TAG,
			attribute: SimpleNormalizer::DI_INDEX_ATTRIBUTE,
			type: SimpleObjectNormalizerInterface::class,
			method: "getNormalizedType",
		));
	}

	/**
	 * @inheritDoc
	 */
	public function getPath () : string
	{
		return \dirname(__DIR__);
	}
}

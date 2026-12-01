<?php declare(strict_types=1);

namespace Torr\SimpleNormalizer\Exception;

/**
 * Thrown when the normalized value is nested deeper than the configured max depth.
 */
final class MaxDepthExceededException extends AbstractNormalizerException
{
}

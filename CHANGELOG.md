1.8.0
=====

* (improvement) Index object normalizers via `TagIndexFromStaticMethodPass` of `21torr/bundle-helpers`. An explicitly set `normalized_type` tag attribute or `#[AsTaggedItem]` index must match `getNormalizedType()`.
* (improvement) Require `21torr/bundle-helpers` 2.4+ and Symfony 8.1+.


1.7.1
=====

* (improvement) Throw dedicated `MaxDepthExceededException` when exceeding the max normalization depth.


1.7.0
=====

* (feature) Normalize `BackedEnum` to their value by default.
* (bug) Fix Symfony 8.1 deprecation of `default_index_method` in tagged locators.
* (improvement) Require PHP 8.5


1.6.0
=====

* (feature) Add `ContextBag` as base helper for using normalizer context.
* (improvement) Reduce normalization overhead by tracking the debug stack internally across recursion instead of mutating it in context on each nested value.
* (improvement) Cache Doctrine-normalized class names in `SimpleNormalizer` to avoid repeated metadata lookups for the same object type.
* (improvement) Add test coverage to ensure class-name normalization is cached across repeated normalization calls.
* (improvement) Optimize `ValidJsonVerifier` by reusing a mutable path stack during traversal instead of allocating a new path array for each nested element.
* (improvement) Add dedicated verifier tests for deep-path reporting and first-invalid-element detection.
* (improvement) Optimize empty `stdClass` detection by using an `(array)` cast check instead of `get_object_vars()`.
* (improvement) Add a default max-depth guard (128) for normalization and JSON verification to mitigate deep-nesting DoS risk.
* (improvement) Add stack trace to all relevant exceptions as getter.
* (improvement) Add stack trace to NormalizationFailedExceptions thrown in custom object normalizers. 


1.5.1
=====

* (improvement) Support Symfony v8+


1.5.0
=====

* (feature) Add normalization stack for better error reporting.


1.4.1
=====

* (improvement) Avoid using deprecated Doctrine internals when resolving class names.


1.4.0
=====

* (feature) Add `ValidJsonVerifier`, that checks, that every normalizer correctly generated JSON-compatible values.


1.3.3
=====

* (improvement) Add convenience default parameters.
* (improvement) Require PHP 8.4+
* (improvement) Bump dependencies.


1.3.2
=====

* (improvement) Allow normalizing empty `stdClass`.


1.3.1
=====

* (improvement) Make `SimpleNormalizer` non-readonly, to allow it to be mocked.


1.3.0
=====

* (feature) Make `SimpleNormalizer` extendable (for testing).
* (improvement) Make `SimpleNormalizer` readonly.


1.2.2
=====

* (improvement) Make `SimpleNormalizer::normalizeArray` public.


1.2.1
=====

* (improvement) Allow Symfony v7.


1.2.0
=====

* (feature) Add `SimpleNormalizer::normalizeMap()`.
* (feature) Add helper VO `ValueWithContext`.
* (improvement) Require PHP 8.3.


1.1.1
=====

* (bug) Move test trait to published namespace.


1.1.0
=====

* (feature) Add public helper trait `SimpleNormalizerTestTrait`.


1.0.1
=====

* (improvement) Add generic `NormalizationFailedException` for usage inside your normalizers.


1.0.0
=====

Initial Release `\o/`

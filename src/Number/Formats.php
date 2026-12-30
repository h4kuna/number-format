<?php declare(strict_types = 1);

namespace h4kuna\Format\Number;

use Closure;
use h4kuna\DataType\Collection\LazyBuilder;
use h4kuna\Format\Number\Formatters\NumberFormatter;
use h4kuna\Format\Number\Formatters\UnitFormatter;
use Override;

/**
 * @extends LazyBuilder<NumberFormatter>
 */
class Formats extends LazyBuilder implements FormatsAccessor
{

	#[Override]
	public function get(int|string $key): Formatter
	{
		return parent::get($key);
	}

	/**
	 * @param Formatter|null $object
	 */
	#[Override]
	protected function createDefaultCallback($object = null): Closure
	{
		if ($object === null) {
			$object = new NumberFormatter();
		}

		if ($object instanceof NumberFormatter) {
			return static fn (string|int $key): Formatter => $object->modify(unit: (string) $key);
		}

		return static fn (string|int $key): Formatter => new UnitFormatter($object, (string) $key); // @phpstan-ignore return.type (the generic type stays NumberFormatter for back compatibility)
	}

}

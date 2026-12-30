<?php declare(strict_types = 1);

namespace h4kuna\Format\Date;

use Closure;
use h4kuna\DataType\Collection\LazyBuilder;
use h4kuna\Format\Date\Formatters\DateTimeFormatter;
use Override;

/**
 * @extends LazyBuilder<Formatter>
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
		if ($object !== null) {
			return static fn (): Formatter => $object;
		}

		return static fn (): DateTimeFormatter => new DateTimeFormatter('Y-m-d H:i:s');
	}

}

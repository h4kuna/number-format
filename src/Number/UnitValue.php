<?php declare(strict_types = 1);

namespace h4kuna\Format\Number;

use Stringable;

/**
 * @internal
 */
final readonly class UnitValue implements Stringable
{

	public function __construct(
		public float $value,
		public string $unit,
	)
	{
	}

	public function __toString(): string
	{
		return $this->value . ' ' . $this->unit;
	}

}

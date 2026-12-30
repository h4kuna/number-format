<?php declare(strict_types = 1);

namespace h4kuna\Format\Number\Formatters;

use h4kuna\Format\Number\Formatter;
use h4kuna\Format\Utils\Space;
use Override;

/**
 * Adds a unit to a formatter which does not support units
 */
final readonly class UnitFormatter implements Formatter
{

	public function __construct(
		private Formatter $formatter,
		private string $unit,
	)
	{
	}

	#[Override]
	public function __invoke(float|int|string|null $number): string
	{
		return $this->format($number);
	}

	#[Override]
	public function format(string|int|float|null $number): string
	{
		$formatted = $this->formatter->format($number);
		if ($this->unit === '') {
			return $formatted;
		}

		return $formatted . Space::NBSP . $this->unit;
	}

}

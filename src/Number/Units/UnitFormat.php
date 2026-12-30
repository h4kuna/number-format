<?php declare(strict_types = 1);

namespace h4kuna\Format\Number\Units;

use h4kuna\Format\Number\Formats;
use h4kuna\Format\Number\Formatter;
use h4kuna\Format\Number\UnitValue;

class UnitFormat
{

	private readonly Formats $formats;


	public function __construct(
		private readonly string $symbol,
		private readonly Unit $unit,
		Formats|Formatter|null $formats = null,
	)
	{
		if ($formats === null) {
			$formats = self::createFormats();
		} elseif ($formats instanceof Formatter) {
			$formatter = $formats;
			$formats = self::createFormats();
			$formats->setDefault($formatter);
		}
		$this->formats = $formats;
	}

	public function convert(
		float $number,
		?string $unitTo = null,
	): string
	{
		return $this->convertFrom($number, null, $unitTo);
	}

	/**
	 * @param string|null $unitFrom - null mean defined in constructor
	 * @param string|null $unitTo - null mean automatic
	 */
	public function convertFrom(
		float $number,
		?string $unitFrom,
		?string $unitTo = null,
	): string
	{
		$unitValue = $this->unit->convertFrom($number, $unitFrom, $unitTo);

		return $this->format($unitValue);
	}

	private function format(UnitValue $unitValue): string
	{
		return $this->formats->get($unitValue->unit . $this->symbol)->format($unitValue->value);
	}

	public function fromString(
		string $value,
		string $unitTo = Unit::BASE,
	): string
	{
		$unitValue = $this->unit->fromString($value, $unitTo);

		return $this->format($unitValue);
	}

	private static function createFormats(): Formats
	{
		return new Formats();
	}

}

<?php declare(strict_types = 1);

namespace h4kuna\Format\Number\Units;

use Override;

class Byte extends Unit
{

	public const array UNITS = [
		Unit::BASE => 0,
		Unit::KILO => 3,
		Unit::MEGA => 6,
		Unit::GIGA => 9,
		Unit::TERA => 12,
		Unit::PETA => 15,
	];


	#[Override]
	protected function convertUnit(
		float $number,
		int $indexFrom,
		int $indexTo,
	): float
	{
		return $number * 1024 ** (($indexFrom - $indexTo) / 3);
	}

}

<?php declare(strict_types = 1);

namespace h4kuna\Format\Number;

use h4kuna\Format\Number\Parameters\ZeroClear;
use h4kuna\Format\Utils\Space;
use function floor;
use function is_numeric;
use function number_format;
use function rtrim;
use function strtr;

/**
 * @phpstan-type TRoundCallback callable(float, int): float
 */
final class NumberFormat
{

	/**
	 * @param TRoundCallback|null $roundCallback
	 */
	public static function unit(
		string|int|float|null $number,
		int $decimals = 2,
		string $decimalPoint = ',',
		string $thousandsSeparator = ' ',
		bool $nbsp = true,
		string $emptyValue = Space::AS_NULL, // must be a string, for immutable behavior of NumberFormat
		bool $zeroIsEmpty = false,
		int $zeroClear = ZeroClear::NO,
		string $mask = '',
		bool $showUnitIfEmpty = true,
		?callable $roundCallback = null,
		string $unit = '',
	): string
	{
		$isNumeric = is_numeric($number);
		$castNumber = $isNumeric ? (float) $number : 0.0;
		$isZero = $castNumber === 0.0;

		if ($isZero && ($isNumeric === false || $zeroIsEmpty === true)) {
			$formatted = $emptyValue === Space::AS_NULL ? '' : $emptyValue;
		} else {
			$castNumber = ($roundCallback ?? Round::create())($castNumber, $decimals);
			if (($zeroClear === ZeroClear::DECIMALS_EMPTY && $decimals > 0 && floor($castNumber) === $castNumber) || $decimals < 0) {
				$decimals = 0;
			}

			$formatted = self::base($castNumber, $decimals, $decimalPoint, $thousandsSeparator);

			if ($zeroClear === ZeroClear::DECIMALS && $decimals > 0) {
				$formatted = self::zeroClear($formatted, $decimalPoint);
			}
		}

		return self::replace(
			$nbsp,
			$formatted,
			$isZero && $showUnitIfEmpty === false ? '' : $mask,
			$unit,
		);
	}

	/**
	 * @param TRoundCallback|null $roundCallback
	 */
	public static function base(
		float $number,
		int $decimals = 2,
		string $decimalPoint = ',',
		string $thousandsSeparator = ' ',
		?callable $roundCallback = null,
	): string
	{
		$round = $decimals;
		if ($decimals < 0) {
			$decimals = 0;
			$roundCallback ??= Round::create();
		}

		if ($roundCallback !== null) {
			$number = ($roundCallback)($number, $round);
		}

		return number_format($number, $decimals, $decimalPoint, $thousandsSeparator);
	}

	private static function zeroClear(
		string $formattedNumber,
		string $decimalPoint,
	): string
	{
		return rtrim(rtrim($formattedNumber, '0'), $decimalPoint);
	}

	private static function replace(
		bool $nbsp,
		string $formattedNumber,
		string $mask,
		string $unit,
	): string
	{
		$result = $formattedNumber;
		if ($mask !== '') {
			// must be done at once, the unit can contain number 1
			$result = strtr($mask, ['1' => $formattedNumber, '⎵' => $unit]);
		}

		if ($nbsp) {
			return Space::nbsp($result);
		}

		return $result;
	}

}

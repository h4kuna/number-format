<?php declare(strict_types = 1);

namespace h4kuna\Format\Number\Formatters;

use Closure;
use h4kuna\Format\Number\Formatter;
use h4kuna\Format\Number\NumberFormat;
use h4kuna\Format\Number\Parameters\ZeroClear;
use h4kuna\Format\Number\Round;
use h4kuna\Format\Utils\Space;
use Override;
use function str_contains;

/**
 * @phpstan-import-type TRoundCallback from NumberFormat
 */
final readonly class NumberFormatter implements Formatter
{

	public string $thousandsSeparator;

	private string $maskReplaced;

	private string $unitReplaced;


	/**
	 * @param string $mask - Mask must contains number 1 and character ⎵ for dynamic unit.
	 * @param Round|TRoundCallback $round
	 */
	public function __construct(
		public int $decimals = 2,
		public string $decimalPoint = ',',
		string $thousandsSeparator = ' ',
		public bool $nbsp = true,
		public ZeroClear $zeroClear = ZeroClear::NO,
		public string $emptyValue = Space::AS_NULL,
		public bool $zeroIsEmpty = false,
		public string $unit = '',
		public bool $showUnitIfEmpty = true,
		public string $mask = '1 ⎵',
		public Round|Closure $round = Round::DEFAULT,
	)
	{
		$this->maskReplaced = $this->initMaskReplaced();
		$this->unitReplaced = $this->replaceSpaces($this->unit);
		$this->thousandsSeparator = $this->initThousandsSeparator($thousandsSeparator);
	}

	#[Override]
	public function __invoke(float|int|string|null $number): string
	{
		return $this->format($number);
	}

	private function initMaskReplaced(): string
	{
		if ($this->unit !== '' && $this->mask !== '') {
			return $this->replaceSpaces($this->mask);
		}
		return '';
	}

	private function replaceSpaces(string $value): string
	{
		if ($this->nbsp) {
			return Space::nbsp($value);
		}

		return $value;
	}

	private function initThousandsSeparator(string $thousandsSeparator): string
	{
		if ($this->nbsp && str_contains($thousandsSeparator, ' ')) {
			return Space::nbsp($thousandsSeparator);
		} elseif ($this->nbsp === false && str_contains($thousandsSeparator, Space::NBSP)) {
			return Space::white($thousandsSeparator);
		}

		return $thousandsSeparator;
	}

	/**
	 * @param Round|TRoundCallback|null $round
	 */
	public function modify(
		?int $decimals = null,
		?string $decimalPoint = null,
		?string $thousandsSeparator = null,
		?bool $nbsp = null,
		?ZeroClear $zeroClear = null,
		?string $emptyValue = null,
		?bool $zeroIsEmpty = null,
		?string $unit = null,
		?bool $showUnitIfEmpty = null,
		?string $mask = null,
		Round|Closure|null $round = null,
	): self
	{
		return new self(
			$decimals ?? $this->decimals,
			$decimalPoint ?? $this->decimalPoint,
			$thousandsSeparator ?? $this->thousandsSeparator,
			$nbsp ?? $this->nbsp,
			$zeroClear ?? $this->zeroClear,
			$emptyValue ?? $this->emptyValue,
			$zeroIsEmpty ?? $this->zeroIsEmpty,
			$unit ?? $this->unit,
			$showUnitIfEmpty ?? $this->showUnitIfEmpty,
			$mask ?? $this->mask,
			$round ?? $this->round,
		);
	}

	#[Override]
	public function format(string|int|float|null $number): string
	{
		return NumberFormat::unit(
			$number,
			$this->decimals,
			$this->decimalPoint,
			$this->thousandsSeparator,
			false,
			$this->emptyValue,
			$this->zeroIsEmpty,
			$this->zeroClear,
			$this->maskReplaced,
			$this->showUnitIfEmpty,
			$this->round,
			$this->unitReplaced,
		);
	}

}

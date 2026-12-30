<?php declare(strict_types = 1);

namespace h4kuna\Format\Number;

use h4kuna\Format\Utils\Percentage as UtilsPercentage;
use Override;
use Stringable;

final readonly class Percentage implements Stringable
{

	public float $ratio;

	public float $smallRatio;


	public function __construct(
		public float $percentage,
		public ?Formatter $format = null,
	)
	{
		$this->smallRatio = UtilsPercentage::smallRatio($this->percentage);
		$this->ratio = UtilsPercentage::ratio($this->smallRatio);
	}

	public function modify(
		float $percentage,
		?Formatter $format = null,
	): self
	{
		return new self($percentage, $format ?? $this->format);
	}

	public function with(float $number): float
	{
		return UtilsPercentage::with($number, $this->ratio);
	}

	public function without(float $number): float
	{
		return UtilsPercentage::without($number, $this->ratio);
	}

	public function withoutDiff(float $number): float
	{
		return UtilsPercentage::withoutDiff($number, $this->ratio);
	}

	public function diff(float $number): float
	{
		return UtilsPercentage::with($number, $this->smallRatio);
	}

	public function deduct(float $number): float
	{
		return UtilsPercentage::deduct($number, $this->smallRatio);
	}

	public function toString(): string
	{
		if ($this->format === null) {
			return (string) $this->percentage;
		}

		return $this->format->format($this->percentage);
	}

	#[Override]
	public function __toString(): string
	{
		return $this->toString();
	}

}

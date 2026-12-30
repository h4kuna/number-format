<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Date\Formatters;

use DateTime;
use DateTimeInterface;
use h4kuna\Format\Date\Formatters\DateTimeFormatter;
use h4kuna\Format\Utils\Space;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DateTimeFormatterTest extends TestCase
{

	public function testInvoke(): void
	{
		$formatter = new DateTimeFormatter('j. n. Y', nbsp: false);

		self::assertSame('2. 1. 1986', $formatter(new DateTime('1986-01-02')));
	}

	/**
	 * @param array{nbsp: bool, emptyValue: string} $parameters
	 */
	#[DataProvider('provideFormat')]
	public function testFormat(
		array $parameters,
		string $expected,
		?DateTimeInterface $date,
	): void
	{
		$intlDateFormatter = new DateTimeFormatter('j. n. Y H:i:s', ...$parameters);
		self::assertSame($expected, $intlDateFormatter->format($date));
	}

	/**
	 * @param array{nbsp: bool, emptyValue: string} $parameters
	 */
	#[DataProvider('provideFormat')]
	public function testModify(
		array $parameters,
		string $expected,
		?DateTimeInterface $date,
	): void
	{
		$dateFormatter = (new DateTimeFormatter('j. n. Y H:i:s'))->modify(...$parameters);
		self::assertSame($expected, $dateFormatter->format($date));
	}

	/**
	 * @return array<mixed>
	 */
	public static function provideFormat(): array
	{
		return [
			[
				['nbsp' => false],
				'2. 1. 1986 00:00:00',
				new DateTime('1986-01-02'),
			],
			[
				[],
				Space::nbsp('2. 1. 1986 00:00:00'),
				new DateTime('1986-01-02'),
			],
			[
				['emptyValue' => '-', 'nbsp' => false],
				'2. 1. 1986 00:00:00',
				new DateTime('1986-01-02'),
			],
			[
				['emptyValue' => '-', 'nbsp' => false],
				'-',
				null,
			],
			[
				['emptyValue' => '- -'],
				Space::nbsp('- -'),
				null,
			],
		];
	}

}

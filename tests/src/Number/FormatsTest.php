<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number;

use h4kuna\DataType\Exceptions\LogicException;
use h4kuna\Format\Number\Formats;
use h4kuna\Format\Number\Formatters\IntlNumberFormatter;
use h4kuna\Format\Number\Formatters\NumberFormatter;
use h4kuna\Format\Number\NativePhp\NumberFormatterFactory;
use h4kuna\Format\Utils\Space;
use PHPUnit\Framework\TestCase;

final class FormatsTest extends TestCase
{

	public function testGet(): void
	{
		$formats = new Formats([
			'EUR' => static fn (): NumberFormatter => new NumberFormatter(decimals: 0, nbsp: false, unit: '€'),
			'GBP' => new NumberFormatter(nbsp: false, unit: '£', mask: '⎵ 1'),
		]);
		$formats->add('CZK', new NumberFormatter(decimals: 3, nbsp: false, unit: 'CZK'));

		self::assertSame('100,000 CZK', $formats->get('CZK')->format(100));
		self::assertSame('5 €', $formats->get('EUR')->format(5));
		self::assertSame('£ 5,00', $formats->get('GBP')->format(5));
	}

	public function testDefaultCallback(): void
	{
		$formats = new Formats();
		$formats->add('USD', static fn (Formats $formats) => $formats->getDefault()('USD', $formats, ['unit' => '$']));
		$formats->setDefault(static function (string|int $key, Formats $self, mixed $options): NumberFormatter {
			/** @var array{unit?: string}|null $options */
			$options ??= [];

			return new NumberFormatter(decimals: 0, nbsp: false, unit: $options['unit'] ?? (string) $key);
		});

		self::assertSame('100 UNKNOWN', $formats->get('UNKNOWN')->format(100));
		self::assertSame('100 $', $formats->get('USD')->format(100));
	}

	public function testDefaultFormatter(): void
	{
		$formats = new Formats();
		$formats->setDefault(new NumberFormatter(decimals: 0, nbsp: false));

		self::assertSame('100 kg', $formats->get('kg')->format(100));
	}

	public function testDefaultIntlFormatter(): void
	{
		$formats = new Formats();
		$formats->setDefault(new IntlNumberFormatter((new NumberFormatterFactory('cs_CZ'))->create()));

		self::assertSame(Space::nbsp('1 000,5 kg'), $formats->get('kg')->format(1000.5));
		self::assertSame(Space::nbsp('1 000,5'), $formats->get('')->format(1000.5));
	}

	public function testDefaultOnlyOnce(): void
	{
		$formats = new Formats();
		$formats->setDefault(new NumberFormatter());

		$this->expectException(LogicException::class);
		$formats->setDefault(new NumberFormatter());
	}

}

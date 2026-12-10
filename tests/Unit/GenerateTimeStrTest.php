<?php

namespace Tests\Unit;

use Carbon\Carbon;
use Maras0830\PayNowSDK\PayNowEncrypt;
use Maras0830\PayNowSDK\PayNowSOAP;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;

class GenerateTimeStrTest extends TestCase
{
    protected function defineEnvironment($app)
    {
        $app['config']->set('paynow.web_no', '53092632');
        $app['config']->set('paynow.cardinal', '93193193193193193193193');
    }

    public static function timeProvider()
    {
        return [
            'mid year' => ['2026-12-10 16:24:07', '6344162407'],
            'jan 1st' => ['2026-01-01 00:00:00', '6001000000'],
            'dec 31st leap year' => ['2028-12-31 23:59:59', '8366235959'],
        ];
    }

    /**
     * Last digit of year + 3-digit day of year + His, on Carbon 2 and Carbon 3.
     *
     * @dataProvider timeProvider
     */
    #[DataProvider('timeProvider')]
    public function testGenerateTimeStr($at, $expected)
    {
        $soap = new class extends PayNowSOAP {};

        $this->assertSame($expected, $soap->generateTimeStr(Carbon::parse($at, 'Asia/Taipei')));
    }

    public function testCheckCodeIsAllDigits()
    {
        $now = Carbon::parse('2026-12-10 16:24:07', 'Asia/Taipei');
        $encrypt = new PayNowEncrypt($now);

        $method = new ReflectionMethod($encrypt, 'generateCheckCode');
        $method->setAccessible(true);

        $this->assertMatchesRegularExpression('/^\d{16}$/', $method->invoke($encrypt, $encrypt->generateTimeStr($now), 'GP'));
    }
}

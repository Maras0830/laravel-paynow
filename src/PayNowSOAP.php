<?php

namespace Maras0830\PayNowSDK;

use SoapClient;
use Carbon\Carbon;

abstract class PayNowSOAP
{
    /** @var SoapClient */
    protected $client;

    protected $response;

    /**
     * @var Carbon
     */
    protected $time;

    /**
     * @return SoapClient
     */
    public function getSoapClient()
    {
        return $this->client;
    }

    public function getLastResponse()
    {
        return $this->response;
    }

    /**
     * @param Carbon $time
     * @return string
     */
    public function generateTimeStr(Carbon $time)
    {
        // Carbon 3 returns a signed float from diffInDays() (Carbon 2: absolute int),
        // which put "-" and "." into the time string and broke generateCheckCode().
        $startOfYear = (int) abs($time->diffInDays($time->copy()->startOfYear()->subDay()));

        $startOfYear = str_pad((string) $startOfYear, 3, '0', STR_PAD_LEFT);

        return substr($time->format('y'), -1) . $startOfYear . $time->format('His');
    }
}

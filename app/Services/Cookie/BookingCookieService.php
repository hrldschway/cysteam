<?php

namespace App\Services\Cookie;

use Illuminate\Support\Facades\Cookie;

class BookingCookieService
{
    public function cookieExists(string $cookieName)
    {
        return !is_null($this->getCookie($cookieName));
    }

    public function getCookie(string $cookieName)
    {
        return request()->cookie($cookieName);
    }

    public function enableUsingCustomPrice()
    {
        Cookie::queue(
            config('cookie.booking.custom_price'),
            config('cookie.enable_value'),
            config('cookie.cookie_lifespan')
        );
    }

    public function disableUsingCustomPrice()
    {
        Cookie::queue(
            config('cookie.booking.custom_price'),
            config('cookie.disable_value'),
            config('cookie.cookie_lifespan')
        );
    }

    public function useCustomPrice(): bool
    {
        if ($this->getCookie(config('cookie.booking.custom_price')) === config('cookie.enable_value')) {
            return true;
        }
        return false;
    }
}

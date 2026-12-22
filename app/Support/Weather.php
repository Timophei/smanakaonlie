<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Погода в Шаманке сейчас — прогноз норвежского метеоинститута (api.met.no, лицензия CC BY 4.0).
 * Ответ хранится полчаса; если сервис молчит, блок показывается без температуры.
 */
class Weather
{
    /** Начало кода погоды => подпись. */
    private const LABELS = [
        'clearsky' => 'Ясно',
        'fair' => 'Малооблачно',
        'partlycloudy' => 'Переменная облачность',
        'cloudy' => 'Облачно',
        'fog' => 'Туман',
    ];

    /**
     * @return array{temperature: int, label: ?string}|null
     */
    public function current(): ?array
    {
        $cached = Cache::get('weather.current');
        if (is_array($cached)) {
            return $cached['data'];
        }

        $data = $this->fetch();
        Cache::put('weather.current', ['data' => $data], now()->addMinutes($data ? 30 : 5));

        return $data;
    }

    /**
     * @return array{temperature: int, label: ?string}|null
     */
    private function fetch(): ?array
    {
        try {
            $response = Http::timeout(3)->connectTimeout(2)
                ->withUserAgent('shamanka.online main@shamanka.online')
                ->get('https://api.met.no/weatherapi/locationforecast/2.0/compact', [
                    'lat' => config('services.weather.lat'),
                    'lon' => config('services.weather.lng'),
                ]);
        } catch (Throwable) {
            return null;
        }

        $now = $response->successful() ? $response->json('properties.timeseries.0.data') : null;
        $temperature = data_get($now, 'instant.details.air_temperature');

        return is_numeric($temperature)
            ? ['temperature' => (int) round($temperature), 'label' => $this->label((string) data_get($now, 'next_1_hours.summary.symbol_code'))]
            : null;
    }

    private function label(string $code): ?string
    {
        foreach (['sleet' => 'Мокрый снег', 'snow' => 'Снег', 'rain' => 'Дождь'] as $part => $label) {
            if (str_contains($code, $part)) {
                return str_starts_with($code, 'light') ? 'Небольшой '.mb_strtolower($label) : $label;
            }
        }

        foreach (self::LABELS as $prefix => $label) {
            if (str_starts_with($code, $prefix)) {
                return $label;
            }
        }

        return null;
    }
}

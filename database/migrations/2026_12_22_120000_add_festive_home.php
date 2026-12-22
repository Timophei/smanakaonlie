<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /** Цвета, с которыми тема «Новый год» создавалась: меняем только их, правки из админки не трогаем. */
    private const OLD_TOKENS = [
        'page-bg' => '#142E2B', 'heading' => '#FFF2D6', 'text' => '#E5EEE8', 'text-muted' => '#AEC3B9',
        'primary' => '#F0C777', 'on-primary' => '#142E2B', 'primary-hover' => '#FFDA91', 'surface' => '#203F38',
        'border' => '#3B594D', 'link' => '#F0C777', 'icon' => '#FFF2D6', 'warning-bg' => '#493C27', 'warning-text' => '#FFE2AA',
    ];

    private const NEW_TOKENS = [
        'page-bg' => '#F6F8F3', 'heading' => '#214B40', 'text' => '#203B33', 'text-muted' => '#5C6C64',
        'primary' => '#B9433E', 'on-primary' => '#FFFFFF', 'primary-hover' => '#99332F', 'surface' => '#FFFFFF',
        'border' => '#D7E2DA', 'link' => '#286447', 'icon' => '#214B40', 'warning-bg' => '#FFF1D6', 'warning-text' => '#654319',
    ];

    /**
     * Праздничная главная: свой вид и содержание у темы, сезонные предложения хозяев
     * и строки блока «Шаманка сегодня».
     */
    public function up(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->string('home_layout', 20)->default('standard');
            $table->json('home')->nullable();
        });

        Schema::table('places', function (Blueprint $table) {
            $table->string('seasonal_offer', 200)->nullable();
        });

        Schema::create('village_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('value', 100)->nullable();
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        foreach (['Шаманская тропа', 'Лыжня', 'Каток', 'Дорога', 'Лёд на Иркуте'] as $sort => $name) {
            DB::table('village_statuses')->insert(['name' => $name, 'sort' => $sort, 'created_at' => now(), 'updated_at' => now()]);
        }

        $theme = DB::table('themes')->where('slug', 'new-year')->first();
        if ($theme) {
            DB::table('themes')->where('id', $theme->id)->update([
                'home_layout' => 'festive',
                'home' => json_encode($this->home()),
                'tokens' => json_encode($this->swapTokens(json_decode($theme->tokens, true) ?? [], self::OLD_TOKENS, self::NEW_TOKENS)),
            ]);
        }
    }

    public function down(): void
    {
        $theme = DB::table('themes')->where('slug', 'new-year')->first();
        if ($theme) {
            DB::table('themes')->where('id', $theme->id)->update([
                'tokens' => json_encode($this->swapTokens(json_decode($theme->tokens, true) ?? [], self::NEW_TOKENS, self::OLD_TOKENS)),
            ]);
        }

        Schema::dropIfExists('village_statuses');
        Schema::table('places', fn (Blueprint $table) => $table->dropColumn('seasonal_offer'));
        Schema::table('themes', fn (Blueprint $table) => $table->dropColumn(['home_layout', 'home']));
    }

    /**
     * @param  array<string, string>  $tokens
     * @param  array<string, string>  $from
     * @param  array<string, string>  $to
     * @return array<string, string>
     */
    private function swapTokens(array $tokens, array $from, array $to): array
    {
        foreach ($from as $name => $value) {
            if (strcasecmp($tokens[$name] ?? '', $value) === 0) {
                $tokens[$name] = $to[$name];
            }
        }

        return $tokens;
    }

    /**
     * Картинка кладётся в папку загрузок, чтобы её можно было заменить из админки.
     */
    private function image(string $file): ?string
    {
        $source = public_path('img/new-year/'.$file);
        if (! File::exists($source)) {
            return null;
        }

        $path = 'themes/new-year/'.$file;
        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, File::get($source));
        }

        return $path;
    }

    /**
     * @return array<string, mixed>
     */
    private function home(): array
    {
        return [
            'hero_image' => $this->image('hero.webp'),
            'hero_season' => 'Зимний сезон 2026–2027',
            'hero_title' => "Новогодняя сказка\nв Шаманке",
            'hero_text' => 'Тёплые домики, жаркие бани и настоящие сибирские приключения на берегу Иркута.',
            'hero_button' => 'Выбрать отдых на праздники',
            'offer_image' => $this->image('podarok.webp'),
            'offer_title' => 'Новогодние предложения',
            'offer_text' => 'Праздничные программы, свободные даты и специальные условия от хозяев Шаманки.',
            'image_note' => 'Зимние иллюстрации на этой странице созданы нейросетью и не являются фотографиями объектов.',
            'services' => [
                ['image' => $this->image('domiki.webp'), 'title' => 'Тёплые домики', 'text' => 'С ночёвкой или на выходные', 'href' => '/uslugi/homes/'],
                ['image' => $this->image('bani.webp'), 'title' => 'Горячие бани', 'text' => 'Парная и отдых после мороза', 'href' => '/uslugi/Bani/'],
                ['image' => $this->image('besedki.webp'), 'title' => 'Беседки и пикники', 'text' => 'Мангал, костёр и компания', 'href' => '/stati/na_piknik/'],
                ['image' => $this->image('priklyucheniya.webp'), 'title' => 'Зимние приключения', 'text' => 'Квадроциклы и прогулки', 'href' => null],
            ],
            'guide' => [
                ['image' => $this->image('tropa.webp'), 'title' => 'Шаманская тропа', 'text' => 'Зимний маршрут к утёсу, виды и правила безопасности.', 'href' => '/stati/tropa/'],
                ['image' => $this->image('zima.webp'), 'title' => 'Активная зима', 'text' => 'Лыжни, катки и прогулочные маршруты.', 'href' => null],
                ['image' => $this->image('doroga.webp'), 'title' => 'Как добраться', 'text' => 'Автобусы, дороги, парковки и транспорт.', 'href' => '/stati/transport/'],
                ['image' => $this->image('selo.webp'), 'title' => 'О Шаманке', 'text' => 'История села, местные традиции и интересные места.', 'href' => null],
            ],
        ];
    }
};

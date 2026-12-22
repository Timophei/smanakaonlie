<?php

namespace Tests\Feature;

use App\Filament\Resources\ThemeResource\Pages\EditTheme;
use App\Filament\Resources\VillageStatusResource;
use App\Models\Article;
use App\Models\Place;
use App\Models\Theme;
use App\Models\User;
use App\Models\VillageStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class FestiveHomeTest extends TestCase
{
    use RefreshDatabase;

    private function fakeWeather(float $temperature = -18.4, string $symbol = 'lightsnow'): void
    {
        Http::fake(['api.met.no/*' => Http::response(['properties' => ['timeseries' => [['data' => [
            'instant' => ['details' => ['air_temperature' => $temperature]],
            'next_1_hours' => ['summary' => ['symbol_code' => $symbol]],
        ]]]]])]);
    }

    public function test_new_year_theme_shows_festive_home_and_other_themes_do_not(): void
    {
        $this->fakeWeather();

        $this->get('/?tema=new-year')->assertOk()
            ->assertSee('Новогодняя сказка')
            ->assertSee('/storage/themes/new-year/hero.webp', false)
            ->assertSee('Ваш зимний отдых')
            ->assertSee('Особо охраняемая', false)
            ->assertSee('data-map-expand', false);

        $this->get('/?tema=winter')->assertOk()
            ->assertDontSee('Новогодняя сказка')
            ->assertSee('Выберите свою прогулку');
    }

    public function test_card_without_link_is_marked_as_coming_soon(): void
    {
        $this->fakeWeather();
        $theme = Theme::firstWhere('slug', 'new-year');
        $theme->update(['home' => [...$theme->home, 'guide' => [], 'services' => [['title' => 'Каток', 'text' => '', 'href' => null, 'image' => null]]]]);

        $this->get('/?tema=new-year')->assertSee('<span class="chip">Скоро</span>', false);

        $theme->update(['home' => [...$theme->home, 'services' => [['title' => 'Каток', 'text' => '', 'href' => '/katok/', 'image' => null]]]]);

        $this->get('/?tema=new-year')->assertDontSee('<span class="chip">Скоро</span>', false)->assertSee('href="/katok/"', false);
    }

    public function test_seasonal_offers_come_before_other_places(): void
    {
        $this->fakeWeather();
        Place::factory()->create(['title' => 'Обычный дом', 'status' => 'published', 'cover' => 'a.jpg']);

        $this->get('/?tema=new-year')->assertSee('Обычный дом')->assertSee('Где отдохнуть на праздники');

        Place::factory()->create(['title' => 'Дом с ёлкой', 'status' => 'published', 'seasonal_offer' => 'Три ночи с баней']);
        Place::factory()->create(['title' => 'Черновик', 'status' => 'draft', 'seasonal_offer' => 'Секретная цена']);

        $this->get('/?tema=new-year')->assertSeeInOrder(['Предложения на праздники', 'Три ночи с баней', 'Обычный дом'])
            ->assertDontSee('Секретная цена');
    }

    public function test_admin_can_edit_festive_home_and_statuses(): void
    {
        $this->actingAs(User::factory()->create());
        $theme = Theme::firstWhere('slug', 'new-year');

        Livewire::test(EditTheme::class, ['record' => $theme->getRouteKey()])
            ->assertFormFieldExists('home.hero_title')
            ->fillForm(['home.hero_title' => 'Рождество в Шаманке'])
            ->call('save')
            ->assertHasNoFormErrors();

        $home = $theme->refresh()->home;
        $this->assertSame('Рождество в Шаманке', $home['hero_title']);
        $this->assertSame('themes/new-year/hero.webp', $home['hero_image']);
        $this->assertSame('Тёплые домики', $home['services'][0]['title']);
        $this->assertSame('themes/new-year/domiki.webp', $home['services'][0]['image']);

        $this->get(VillageStatusResource::getUrl())->assertOk()->assertSee('Лыжня');
    }

    public function test_village_statuses_come_from_the_admin(): void
    {
        $this->fakeWeather();
        VillageStatus::where('name', 'Лыжня')->update(['value' => 'Открыта, 3 км']);

        $this->get('/?tema=new-year')->assertSee('Открыта, 3 км')->assertSee('Уточняется')->assertSee('−18 °C')->assertSee('Небольшой снег');
    }

    public function test_page_opens_when_the_weather_service_is_down(): void
    {
        Http::fake(fn () => throw new ConnectionException('timeout'));

        $this->get('/?tema=new-year')->assertOk()->assertSee('Нет актуальных данных');
    }

    public function test_only_published_articles_are_listed(): void
    {
        $this->fakeWeather();
        Article::factory()->create(['title' => 'Зимний пикник', 'status' => 'published']);
        Article::factory()->create(['title' => 'Черновая статья', 'status' => 'draft']);

        $this->get('/?tema=new-year')->assertSee('Зимний пикник')->assertDontSee('Черновая статья');
    }
}

<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Тесты не ходят в сеть: погода и другие внешние сервисы подменяются там, где нужны
        Http::preventStrayRequests();
    }
}

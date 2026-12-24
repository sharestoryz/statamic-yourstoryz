<?php

namespace YourStoryz\StatamicYourStoryz\Tests;

use Statamic\Testing\AddonTestCase;
use YourStoryz\LaravelYourStoryz\YourStoryzServiceProvider;
use YourStoryz\StatamicYourStoryz\ServiceProvider;

abstract class TestCase extends AddonTestCase
{
    protected string $addonServiceProvider = ServiceProvider::class;

    protected function getPackageProviders($app): array
    {
        return [...parent::getPackageProviders($app), YourStoryzServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('statamic.editions.pro', true);
    }
}

<?php

namespace Bretto36\CspReporting\Tests;

class TestCase extends \Orchestra\Testbench\TestCase
{
    protected function getPackageProviders($app): array
    {
        return ['Bretto36\CspReporting\ServiceProvider'];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));
        $app['config']->set('csp-reporting.enabled', true);
    }
}

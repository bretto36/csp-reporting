<?php

namespace Bretto36\CspReporting\Tests;

use Illuminate\Support\Facades\Route;

class CspReportingDisabledTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        $app['config']->set('csp-reporting.enabled', false);
    }

    public function test_route_is_not_registered_when_disabled()
    {
        $this->assertFalse(Route::has('csp-reporting.report'));

        $this->postJson('/csp-reporting/report', ['csp-report' => []])
            ->assertNotFound();
    }
}

<?php

namespace Bretto36\CspReporting\Tests;

class CspReportingCustomUriTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('csp-reporting.route.uri', '/different-path');
    }

    public function test_route_uses_configured_uri()
    {
        $this->assertSame(url('/csp-reporting/different-path'), route('csp-reporting.report'));

        $this->postJson('/csp-reporting/different-path', ['csp-report' => ['blocked-uri' => 'inline']])
            ->assertOk();

        $this->postJson('/csp-reporting/report', ['csp-report' => ['blocked-uri' => 'inline']])
            ->assertNotFound();
    }
}

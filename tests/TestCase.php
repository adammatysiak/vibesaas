<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // CI/unit tests do not build frontend assets before rendering Blade views.
        $this->withoutVite();
    }
}

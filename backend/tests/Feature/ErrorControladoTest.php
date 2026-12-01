<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorControladoTest extends TestCase
{
    public function test_error_controlado(): void
    {
        $this->assertTrue(false, 'Error controlado para la práctica');
    }
}

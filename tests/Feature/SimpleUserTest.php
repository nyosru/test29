<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SimpleUserTest extends TestCase
{

    /** @test */
    public function basic_test()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }
}

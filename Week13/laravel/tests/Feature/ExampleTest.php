<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_halaman_tutorial_tampil(): void
    {
        $this->get('/')->assertOk()->assertSee('Hello, World!');
        $this->get('/halo')->assertOk()->assertSee('Halo, bro');
        $this->get('/halo-juga')->assertOk()->assertSee('halo juga, bro');
        $this->get('/register')->assertOk()->assertSee('Form Registrasi');
    }
}

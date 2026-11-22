<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ExampleTest extends DuskTestCase
{
    /**
     * Landing page publik dapat dibuka tanpa login.
     */
    public function test_landing_page_dapat_dibuka(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                ->assertSee('Selamat Datang di')
                ->assertSee('PosyanduKu');
        });
    }
}

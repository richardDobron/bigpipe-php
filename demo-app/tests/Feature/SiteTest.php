<?php

namespace Tests\Feature;

use Tests\TestCase;

class SiteTest extends TestCase
{
    public function test_an_unknown_address_shows_the_404_page(): void
    {
        $this->get('/no-such-page')
            ->assertNotFound()
            ->assertSee('This page never arrived.')
            ->assertSee('Back to the start');
    }

    public function test_the_top_bar_groups_the_demo_app_in_a_recipes_menu(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Skip to content')
            ->assertSee('Recipes')
            ->assertSeeInOrder(['class="menu-panel"', '/app/posts', '/app/shop', '/app/dashboard', '/app/profile']);
    }

    public function test_the_page_loads_nothing_from_a_third_party_for_its_look(): void
    {
        $this->get('/')
            ->assertDontSee('fonts.googleapis.com')
            ->assertDontSee('cdnjs.cloudflare.com');
    }

    public function test_the_home_page_draws_its_arrows(): void
    {
        $this->get('/')->assertDontSee('→', false);
    }
}

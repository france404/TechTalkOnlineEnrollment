<?php

namespace Tests\Feature;

use App\Models\Tool;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PublicToolsCatalogTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_homepage_shows_tools_nav_and_active_tool_details(): void
    {
        $tool = Tool::factory()->create([
            'name' => 'Hot Air Rework Station',
            'price' => 4500,
            'stock' => 7,
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('TOOLS', false)
            ->assertSee('Hot Air Rework Station', false)
            ->assertSee('PHP 4,500.00', false)
            ->assertSee('7 in stock', false)
            ->assertSee(route('public.tools'), false)
            ->assertSee(route('public.contact', ['tool' => $tool->name]), false);
    }

    public function test_tools_page_lists_active_tools_with_price_and_stock(): void
    {
        Tool::factory()->create([
            'name' => 'Digital Multimeter',
            'price' => 1800.5,
            'stock' => 12,
        ]);

        $this->get(route('public.tools'))
            ->assertOk()
            ->assertSee('Digital Multimeter', false)
            ->assertSee('PHP 1,800.50', false)
            ->assertSee('12 in stock', false)
            ->assertSee('INQUIRE', false);
    }

    public function test_inactive_tools_are_hidden_from_homepage_and_tools_page(): void
    {
        Tool::factory()->inactive()->create([
            'name' => 'Hidden Microscope',
            'price' => 9000,
            'stock' => 3,
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertDontSee('Hidden Microscope', false);

        $this->get(route('public.tools'))
            ->assertOk()
            ->assertDontSee('Hidden Microscope', false)
            ->assertSee('Repair tools will appear here soon.', false);
    }

    public function test_out_of_stock_tool_shows_out_of_stock_label(): void
    {
        Tool::factory()->outOfStock()->create([
            'name' => 'Tweezers Set',
            'price' => 350,
        ]);

        $this->get(route('public.tools'))
            ->assertOk()
            ->assertSee('Tweezers Set', false)
            ->assertSee('Out of stock', false);
    }

    public function test_inquire_opens_contact_page_with_the_tool_name(): void
    {
        $tool = Tool::factory()->create([
            'name' => 'Soldering Iron',
        ]);

        $this->get(route('public.contact', ['tool' => $tool->name]))
            ->assertOk()
            ->assertSee('You are inquiring about', false)
            ->assertSee('Soldering Iron', false);
    }

    public function test_tool_names_with_html_are_escaped_on_the_tools_page(): void
    {
        Tool::factory()->create([
            'name' => '<script>alert("xss")</script>',
        ]);

        $this->get(route('public.tools'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false);
    }
}

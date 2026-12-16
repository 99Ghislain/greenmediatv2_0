<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\View;
use Tests\TestCase;

class GuestDataLoadingTest extends TestCase
{
    public function test_guest_data_is_loaded_only_for_public_views_and_reused(): void
    {
        $loads = 0;
        $expected = [[collect(), array_fill(0, 6, collect())]];

        $this->app->scoped('green-media.guest-data', function () use (&$loads, $expected): array {
            $loads++;

            return $expected;
        });

        $factory = View::getFacadeRoot();
        $seo = View::make('layouts.sections.seo');
        $factory->callComposer($seo);
        $this->assertSame(0, $loads);
        $this->assertArrayNotHasKey('guestprodData', $seo->getData());

        $page = View::make('contents.guests.allvideos');
        $this->assertSame(0, $loads);
        $factory->callComposer($page);
        $this->assertSame(1, $loads);
        $this->assertSame($expected, $page->getData()['guestprodData']);

        $layout = View::make('layouts.guestLayout');
        $factory->callComposer($layout);
        $this->assertSame(1, $loads);
        $this->assertSame($expected, $layout->getData()['guestprodData']);
    }
}

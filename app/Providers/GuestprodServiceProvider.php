<?php

namespace App\Providers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class GuestprodServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Resolve once per request, only when a public view needs these data.
        $this->app->scoped('green-media.guest-data', static function (): array {
            $guestprodData[0] = DB::table('partenaires')->get();

            $xpub[0] = Controller::svphxpub(1, 2);
            $xpub[1] = Controller::svphxpub();
            $xpub[2] = Controller::svphxpub(3, 2);
            $xpub[3] = Controller::svphxpub(4, 2);
            $xpub[4] = Controller::svphxpub(5, 2);
            $xpub[5] = Controller::svphxpub(6, 2);
            $guestprodData[1] = $xpub;

            // Preserve the original nested structure consumed by public views.
            return [$guestprodData];
        });
    }

    public function boot(): void
    {
        View::composer([
            'contents.guests.*',
            'layouts.guestLayout',
            'layouts.sections.headers.guestnavheader',
            'layouts.sections.footers.guest',
        ], static function (BladeView $view): void {
            $view->with('guestprodData', app('green-media.guest-data'));
        });
    }
}

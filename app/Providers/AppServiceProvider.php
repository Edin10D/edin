<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Support\Facades\FilamentView;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        FilamentView::registerRenderHook('panels::head.end', static fn () => <<<'HTML'
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.title = "Driv'n Cook";
  });
</script>
HTML);
    }
}

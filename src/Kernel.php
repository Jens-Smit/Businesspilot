<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function boot(): void
    {
        // Einheitliche Zeitzone für Web, CLI und Scheduler
        date_default_timezone_set('Europe/Berlin');
        parent::boot();
    }
}

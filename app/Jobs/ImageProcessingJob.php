<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Image;

class ImageProcessingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(private string $path) {}

    public function handle(): void
    {
        $name = pathinfo($this->path, PATHINFO_FILENAME);
        $base = Image::fromStorage($this->path, 'public')->orient();

        foreach (config('images.sizes') as $s) {
            $base
                ->cover($s['w'], $s['h'])
                ->toWebp()
                ->quality((int) $s['quality'])
                ->storeAs(rtrim($s['path'], '/'), "{$name}.webp", 'public');
        }
    }
}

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


    public function __construct(private string $path)
    {
    }

    public function handle(): void
    {
        Image::fromStorage($this->path, 'public')
            ->cover(config('images.sizes.400.w'), config('images.sizes.400.h'))
            ->toWebp()
            ->quality(80)
            ->storePublicly('photos', 'public');
    }
}

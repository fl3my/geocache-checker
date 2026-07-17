<?php

namespace App\Providers;

use App\Images\Transformations\AddText;
use Illuminate\Support\Facades\Image;
use Intervention\Image\Alignment;
use Intervention\Image\Interfaces\ImageInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Image::transformUsing('imagick', AddText::class, function (ImageInterface $image, AddText $t) {

            $x = match ($t->horizontal) {
                Alignment::LEFT => $t->margin,
                Alignment::CENTER => intdiv($image->width(), 2),
                Alignment::RIGHT => $image->width() - $t->margin,
            };

            $y = match ($t->vertical) {
                Alignment::TOP => $t->margin,
                Alignment::CENTER => intdiv($image->height(), 2),
                Alignment::BOTTOM => $image->height() - $t->margin,
            };


            $image->text($t->value, $x, $y, function ($font) use ($t) {
                $font->filename(public_path('fonts/ARIALBD 1.TTF'));
                $font->size($t->size);
                $font->color($t->color);
                $font->align($t->horizontal, $t->vertical);
            });

            return $image;
        });

    }
}

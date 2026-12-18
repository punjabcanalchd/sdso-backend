<?php

namespace Modules\Front\Repositories;

use App\Models\Setting;
use App\Models\Slider;
use App\Models\SliderImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class SliderRepository
{
    public function getHomeSliderImages(): array
    {
        return $this->getHomeSliderData()['images'];
    }

    /**
     * Fetch active home slider images filtered by the enable_animated_banner setting.
     */
    public function getHomeSliderData(): array
    {
        $settings = Setting::whereIn('config_key', [
            'home_slider',
            'enable_animated_banner',
            'slider_timing',
        ])->pluck('config_value', 'config_key');

        $homeSliderId = (int) ($settings->get('home_slider') ?: 2);
        $animVal = strtolower(trim((string) $settings->get('enable_animated_banner', '0')));
        $isAnimatedEnabled = in_array($animVal, ['1', 'true', 'y', 'yes'], true);
        $sliderTiming = (int) ($settings->get('slider_timing') ?: 5000);

        $slider = Slider::where('slider_id', $homeSliderId)
            ->where('status', 1)
            ->first();

        if (!$slider) {
            return [
                'images'                 => [],
                'enable_animated_banner' => $isAnimatedEnabled,
                'slider_timing'          => $sliderTiming,
            ];
        }

        if ($isAnimatedEnabled) {
            $images = $this->queryImagesByType($slider->slider_id, 'gif');

            // Fallback to regular images if animated banner is enabled but no active GIF exists
            if (empty($images)) {
                $images = $this->queryImagesByType($slider->slider_id, 'image');
            }
        } else {
            $images = $this->queryImagesByType($slider->slider_id, 'image');
        }

        return [
            'images'                 => $images,
            'enable_animated_banner' => $isAnimatedEnabled,
            'slider_timing'          => $sliderTiming > 0 ? $sliderTiming : 5000,
        ];
    }

    private function queryImagesByType(int $sliderId, string $type): array
    {
        $imageNameColumn = DB::getTablePrefix() . 'slider_images.image_name';

        $query = SliderImage::join('sliders', 'slider_images.slider_id', '=', 'sliders.slider_id')
            ->where('slider_images.slider_id', $sliderId)
            ->where('slider_images.status', 1)
            ->where('sliders.status', 1);

        if ($type === 'gif') {
            $query->where(function (Builder $q) use ($imageNameColumn) {
                $q->where('slider_images.file_type', 'gif')
                    ->orWhereRaw("LOWER({$imageNameColumn}) LIKE '%.gif'");
            });
        } else {
            $query->where(function (Builder $q) use ($imageNameColumn) {
                $q->where('slider_images.file_type', 'image')
                    ->orWhere(function (Builder $sq) use ($imageNameColumn) {
                        $sq->whereNull('slider_images.file_type')
                            ->whereRaw("LOWER({$imageNameColumn}) NOT LIKE '%.gif'");
                    });
            });
        }

        return $query
            ->orderBy('slider_images.sort_order', 'ASC')
            ->orderBy('slider_images.id', 'DESC')
            ->select('slider_images.*', 'sliders.name')
            ->get()
            ->toArray();
    }
}

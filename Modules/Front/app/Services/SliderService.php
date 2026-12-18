<?php

namespace Modules\Front\Services;

use Modules\Front\Repositories\SliderRepository;

class SliderService
{
    protected SliderRepository $repository;

    public function __construct(SliderRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getHomeSliders(): array
    {
        $data = $this->repository->getHomeSliderData();
        $homeSlider = $data['images'];

        return [
            'results'                => $homeSlider,
            'total'                  => count($homeSlider),
            'enable_animated_banner' => $data['enable_animated_banner'],
            'slider_timing'          => $data['slider_timing'],
        ];
    }
}

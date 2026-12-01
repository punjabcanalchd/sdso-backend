<?php

namespace Modules\Front\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Front\Services\HomeService;
class HomeController extends Controller
{
    public function __construct(
        private HomeService $homeService
    ) {}

     public function index(string $language = 'en')
     {            
        $homeData = $this->homeService->getHomeData($language);    
        return response()->json([
            'success' => true,
            'message' => 'Homepage data fetched successfully.',
            'data' => $this->homeService->getHomeData($language),
        ], 200);
     }
   
    }

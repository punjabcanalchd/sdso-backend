<?php

namespace Modules\Front\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Front\Services\MenuService;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function __construct(
        private MenuService $menuService
    ) {}

    public function index(Request $request)
    {    
        $language = $request->get('language', 'en');    
        return response()->json([
            'success' => true,
            'data' => $this->menuService->getActiveMenus($language),
        ]);
    }
}

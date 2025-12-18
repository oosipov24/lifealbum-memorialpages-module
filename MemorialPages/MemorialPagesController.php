<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

use App\Services\MemorialPageService;
use Illuminate\Support\Facades\Storage;



class MemorialPagesController extends Controller
{
    protected $memorialPageService, $qrCodeService;

    public function __construct(MemorialPageService $memorialPageService, QrCodeService $qrCodeService)
    {
        $this->memorialPageService = $memorialPageService;
    }


    public function list()
    {
        $memorialPages = $this->memorialPageService->getMemorialPagesWithDetails();

        return response()->json($memorialPages);
    }


}
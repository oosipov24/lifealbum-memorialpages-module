<?php

namespace App\Services;

use App\Models\MemorialPage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MemorialPageService
{

    public function getMemorialPagesWithDetails()
    {
        return DB::table('memorial_pages')
            ->leftJoin('reports', 'memorial_pages.id', '=', 'reports.memorial_page_id')
            ->leftJoin('memorial_page_user', 'memorial_pages.id', '=', 'memorial_page_user.memorial_page_id')
            ->select(
                'memorial_pages.id as mp_id',
                'memorial_pages.user_id as keeper_id',
                'memorial_pages.privacy_setting as status',
                DB::raw('COUNT(DISTINCT reports.id) as reports_count'), // Считаем количество репортов
                'memorial_pages.used_storage_size as storage_used',
                'memorial_pages.qr_code',
                DB::raw('COUNT(DISTINCT memorial_page_user.user_id) as users_assigned_to_mp') // Считаем количество пользователей
            )
            ->groupBy(
                'memorial_pages.id',
                'memorial_pages.user_id',
                'memorial_pages.privacy_setting',
                'memorial_pages.used_storage_size',
                'memorial_pages.qr_code'
            )
            ->get();
    }

}

<?php

namespace App\Http\Controllers\V1\Guest;

use App\Http\Controllers\Controller;
use App\Models\Notice;

class NoticeController extends Controller
{
    /**
     * 登录页公告：未登录也可读取，只返回启用且标记为登录页展示的公告。
     */
    public function login()
    {
        $notices = Notice::query()
            ->where('show', true)
            ->where('show_on_login', true)
            ->orderBy('sort', 'ASC')
            ->orderBy('id', 'DESC')
            ->limit(5)
            ->get([
                'id',
                'title',
                'title_en',
                'content',
                'content_en',
            ]);

        return $this->success($notices);
    }
}

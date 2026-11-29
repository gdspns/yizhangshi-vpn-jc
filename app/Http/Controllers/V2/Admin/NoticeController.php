<?php

namespace App\Http\Controllers\V2\Admin;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NoticeSave;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NoticeController extends Controller
{
    public function fetch(Request $request)
    {
        return $this->success(
            Notice::orderBy('sort', 'ASC')
                ->orderBy('id', 'DESC')
                ->get()
        );
    }

    public function save(NoticeSave $request)
    {
        $data = $request->only([
            'title',
            'content',
            'img_url',
            'tags',
            'show',
            'popup'
        ]);
        if (!$request->input('id')) {
            if (!Notice::create($data)) {
                return $this->fail([500, '保存失败']);
            }
        } else {
            try {
                Notice::find($request->input('id'))->update($data);
            } catch (\Exception $e) {
                return $this->fail([500, '保存失败']);
            }
        }
        return $this->success(true);
    }



    public function show(Request $request)
    {
        if (empty($request->input('id'))) {
            return $this->fail([500, '公告ID不能为空']);
        }
        $notice = Notice::find($request->input('id'));
        if (!$notice) {
            return $this->fail([400202, '公告不存在']);
        }
        $notice->show = $notice->show ? 0 : 1;
        if (!$notice->save()) {
            return $this->fail([500, '保存失败']);
        }

        return $this->success(true);
    }

    public function drop(Request $request)
    {
        if (empty($request->input('id'))) {
            return $this->fail([422, '公告ID不能为空']);
        }
        $notice = Notice::find($request->input('id'));
        if (!$notice) {
            return $this->fail([400202, '公告不存在']);
        }
        if (!$notice->delete()) {
            return $this->fail([500, '删除失败']);
        }
        return $this->success(true);
    }

    /**
     * 后台公告管理页的「登录页公告」列表。
     */
    public function loginFetch(Request $request)
    {
        return $this->success(
            Notice::query()
                ->where('show_on_login', true)
                ->orderBy('sort', 'ASC')
                ->orderBy('id', 'DESC')
                ->get()
        );
    }

    /**
     * 新增/编辑登录页公告。
     */
    public function loginSave(Request $request)
    {
        $params = $request->validate([
            'id' => 'nullable|integer',
            'title' => 'required|string|max:250',
            'content' => 'required|string',
            'title_en' => 'nullable|string|max:250',
            'content_en' => 'nullable|string',
            'show' => 'nullable|boolean',
        ], [
            'title.required' => '标题不能为空',
            'content.required' => '内容不能为空',
        ]);

        $data = [
            'title' => $params['title'],
            'content' => $params['content'],
            'title_en' => $params['title_en'] ?? null,
            'content_en' => $params['content_en'] ?? null,
            'show' => !empty($params['show']) ? 1 : 0,
            'show_on_login' => 1,
        ];

        if (!empty($params['id'])) {
            $notice = Notice::query()->where('id', $params['id'])->where('show_on_login', true)->first();
            if (!$notice) {
                return $this->fail([400202, '公告不存在']);
            }
            $notice->update($data);
        } else {
            Notice::create($data);
        }

        return $this->success(true);
    }

    public function loginShow(Request $request)
    {
        $notice = Notice::query()
            ->where('id', $request->input('id'))
            ->where('show_on_login', true)
            ->first();
        if (!$notice) {
            return $this->fail([400202, '公告不存在']);
        }
        $notice->show = $notice->show ? 0 : 1;
        $notice->save();
        return $this->success(true);
    }

    public function loginDrop(Request $request)
    {
        $notice = Notice::query()
            ->where('id', $request->input('id'))
            ->where('show_on_login', true)
            ->first();
        if (!$notice) {
            return $this->fail([400202, '公告不存在']);
        }
        $notice->delete();
        return $this->success(true);
    }

    public function sort(Request $request)
    {
        $params = $request->validate([
            'ids' => 'required|array'
        ]);

        try {
            DB::beginTransaction();
            foreach ($params['ids'] as $k => $v) {
                $notice = Notice::findOrFail($v);
                $notice->update(['sort' => $k + 1]);
            }
            DB::commit();
            return $this->success(true);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error($e);
            return $this->fail([500, '排序保存失败']);
        }
    }
}

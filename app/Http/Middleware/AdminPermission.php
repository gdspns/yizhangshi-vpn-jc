<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * 后台细粒度权限：GET 一律可读（只查看），写操作按菜单分组校验。
 *
 * 权限存在 v2_user.admin_permissions（JSON），结构为 module => [子菜单...]。
 * 1 号管理员和从未保存过权限的老管理员保持全部可改。
 */
class AdminPermission
{
    /** 这些请求虽然用 POST，但只是查询/导出，不算修改。 */
    private const READ_ONLY_POST = [
        'user/fetch',
        'order/fetch',
        'order/detail',
        'payment/getPaymentForm',
        'theme/getThemeConfig',
        'gift-card/templates',
        'gift-card/codes',
        'gift-card/usages',
        'gift-card/statistics',
        'stat/getStatUser',
        'system/getAuditLog',
    ];

    public function handle($request, Closure $next)
    {
        /** @var User|null $user */
        $user = Auth::guard('sanctum')->user();
        if (!$user instanceof User || !$user->is_admin) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $method = strtoupper($request->method());
        if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $next($request);
        }

        $path = $request->path();
        foreach (self::READ_ONLY_POST as $readOnly) {
            if (strpos($path, '/' . $readOnly) !== false) {
                return $next($request);
            }
        }

        $target = $this->resolveTarget($path);
        if ($target === null) {
            return $next($request);
        }

        if ($user->canManageAdminModule($target[0], $target[1])) {
            return $next($request);
        }

        // 不能返回 403：后台 SPA 的 axios 拦截器把 401/403 都当成登录失效，
        // 会清掉登录态跳转登录页。改用 200 + 业务码，由前端弹「当前只能查看」提示。
        return response()->json([
            'status'  => 'fail',
            'code'    => 'NO_MODIFY_PERMISSION',
            'data'    => null,
            'message' => '当前只能查看，你没有该模块的修改权限',
        ], 200);
    }

    /** 把后台路由映射到 [分组, 左侧菜单子项]。 */
    private function resolveTarget(string $path): ?array
    {
        // 实际路径形如 /api/v2/{secure_path}/user/update，secure_path 在 v2 之后。
        if (!preg_match('~^/?api/v2/[^/]+/([^/]+)(?:/([^/]+))?~', $path, $matches)) {
            return null;
        }
        $prefix = $matches[1];
        $sub = $matches[2] ?? '';

        switch ($prefix) {
            case 'config':
            case 'mail':
                return ['system', 'config'];
            case 'notice':
                return ['system', 'notice'];
            case 'knowledge':
                return ['system', 'knowledge'];
            case 'payment':
                return ['system', 'payment'];
            case 'system':
                return ['system', 'config'];
            case 'theme':
                return ['system', 'theme'];
            case 'plugin':
                return ['system', 'plugin'];
            case 'ticket':
                return ['system', 'config'];
            case 'server':
                if ($sub === 'group') {
                    return ['node', 'group'];
                }
                if ($sub === 'route') {
                    return ['node', 'route'];
                }
                if ($sub === 'machine') {
                    return ['node', 'machine'];
                }
                if ($sub === 'manage') {
                    return ['node', 'manage'];
                }
                return null;
            case 'plan':
                return ['subscribe', 'plan'];
            case 'order':
                return ['subscribe', 'order'];
            case 'coupon':
                return ['subscribe', 'coupon'];
            case 'gift-card':
                return ['subscribe', 'gift-card'];
            case 'user':
                return ['user', 'manage'];
            case 'traffic-reset':
                return ['user', 'manage'];
            case 'software':
                return ['software', 'software'];
            default:
                return null;
        }
    }
}

<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use App\Helpers\PasswordHelper;
use App\Models\Admin;
use App\Notifications\Admin\AdminCredentialNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Service tầng nghiệp vụ quản lý tài khoản Quản trị viên (Admins).
 * Thuộc Module 5: Nhân sự & RBAC (Endpoints 72 - 76).
 */
class AdminUserService
{
    /**
     * Liệt kê danh sách các tài khoản Quản trị viên toàn hệ thống có phân trang và tìm kiếm.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAdminList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Admin::query();

        // 1. Tìm kiếm theo từ khóa (Họ tên, email, số điện thoại)
        $keyword = $filters['keyword'] ?? $filters['search'] ?? $filters['q'] ?? null;
        if (!empty($keyword)) {
            $term = '%' . trim($keyword) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('full_name', 'like', $term)
                  ->orWhere('email', 'like', $term)
                  ->orWhere('phone', 'like', $term);
            });
        }

        // 2. Lọc theo trạng thái tài khoản (ACTIVE, LOCKED, PENDING)
        if (!empty($filters['status'])) {
            $query->where('status', strtoupper(trim($filters['status'])));
        }

        // 3. Lọc theo quyền Super Admin
        if (isset($filters['is_super_admin'])) {
            $isSuper = filter_var($filters['is_super_admin'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (!is_null($isSuper)) {
                $query->where('is_super_admin', $isSuper);
            }
        }

        return $query->latest('created_at')->paginate($perPage);
    }

    /**
     * Tạo tài khoản Quản trị viên mới.
     *
     * @param array $data
     * @return Admin
     */
    public function createAdmin(array $data): Admin
    {
        $admin = DB::transaction(function () use ($data) {
            $plainPassword = !empty($data['password'])
                ? trim((string) $data['password'])
                : PasswordHelper::generateSecurePassword(10, 'Ad@');

            $admin = Admin::create([
                'full_name'      => $data['full_name'],
                'email'          => $data['email'],
                'phone'          => $data['phone'] ?? null,
                'password'       => Hash::make($plainPassword),
                'is_super_admin' => (bool) ($data['is_super_admin'] ?? false),
                'status'         => $data['status'] ?? 'ACTIVE',
            ]);

            $admin->plain_password = $plainPassword;

            $notif = app(NotificationService::class);
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'staff', 'success', 'Nhân sự mới', "Tạo tài khoản Quản trị viên: {$admin->full_name}", $admin->email, null, '/admin/staff');
            $notif->notifyUser(\App\Enums\UserRole::ADMIN->value, (string) $admin->id, 'staff', 'success', 'Chào mừng', 'Tài khoản Quản trị viên của bạn đã được kích hoạt', $admin->email, null, '/admin/dashboard');

            return $admin;
        });

        app(NotificationService::class)->sendSafely(
            $admin,
            new AdminCredentialNotification(
                plainPassword: $admin->plain_password,
                isSuperAdmin: (bool) $admin->is_super_admin,
                isReset: false
            ),
            'AdminCredentialNotification'
        );

        return $admin;
    }

    /**
     * Xem thông tin chi tiết một tài khoản Quản trị viên theo UUID v7.
     *
     * @param string $id
     * @return Admin
     */
    public function getAdminById(string $id): Admin
    {
        return Admin::findOrFail($id);
    }

    /**
     * Cập nhật thông tin tài khoản Quản trị viên.
     * Cấm tự tước quyền Super Admin hoặc tự khóa/thay đổi trạng thái tài khoản đang đăng nhập của chính mình.
     * Cấm hạ quyền hoặc khóa Quản trị viên cấp cao (Super Admin) duy nhất còn lại của hệ thống.
     *
     * @param string $id
     * @param array $data
     * @param Admin|null $currentAdmin
     * @return Admin
     * @throws BusinessException
     */
    public function updateAdmin(string $id, array $data, ?Admin $currentAdmin = null): Admin
    {
        $admin = Admin::findOrFail($id);
        $isSelf = $currentAdmin && ($currentAdmin->id === $admin->id);

        // 1. Kiểm tra bảo vệ tự chỉnh sửa tài khoản đang đăng nhập (Self-protection)
        if ($isSelf) {
            // Không được tự bỏ quyền Super Admin
            if ($admin->is_super_admin && array_key_exists('is_super_admin', $data) && empty($data['is_super_admin'])) {
                throw new BusinessException('Bạn không thể tự tước quyền Quản trị viên cấp cao (Super Admin) của chính mình.', 422);
            }

            // Không được tự thay đổi trạng thái khác ACTIVE (tự khóa mình)
            if (array_key_exists('status', $data) && strtoupper((string) $data['status']) !== 'ACTIVE') {
                throw new BusinessException('Bạn không thể tự khóa hoặc thay đổi trạng thái tài khoản đang đăng nhập của chính mình.', 422);
            }
        }

        // 2. Kiểm tra bảo vệ Super Admin duy nhất còn lại của toàn hệ thống
        if ($admin->is_super_admin) {
            $demoting = array_key_exists('is_super_admin', $data) && empty($data['is_super_admin']);
            $locking = array_key_exists('status', $data) && strtoupper((string) $data['status']) !== 'ACTIVE';

            if ($demoting || $locking) {
                $otherActiveSuperAdmins = Admin::where('is_super_admin', true)
                    ->where('status', 'ACTIVE')
                    ->where('id', '!=', $admin->id)
                    ->count();

                if ($otherActiveSuperAdmins < 1) {
                    throw new BusinessException('Hệ thống phải duy trì tối thiểu 1 Quản trị viên cấp cao (Super Admin) đang hoạt động. Không thể hạ quyền hoặc khóa tài khoản này.', 422);
                }
            }
        }

        $updateData = [];

        if (array_key_exists('full_name', $data)) {
            $updateData['full_name'] = $data['full_name'];
        }
        if (array_key_exists('email', $data)) {
            $updateData['email'] = $data['email'];
        }
        if (array_key_exists('phone', $data)) {
            $updateData['phone'] = $data['phone'];
        }
        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }
        if (array_key_exists('is_super_admin', $data)) {
            // Nếu là tài khoản của chính mình và đang là Super Admin, luôn bảo lưu quyền Super Admin
            $updateData['is_super_admin'] = ($isSelf && $admin->is_super_admin) ? true : (bool) $data['is_super_admin'];
        }
        if (array_key_exists('status', $data)) {
            // Nếu là tài khoản của chính mình, luôn bảo lưu trạng thái ACTIVE
            $updateData['status'] = $isSelf ? 'ACTIVE' : $data['status'];
        }

        $admin->update($updateData);

        $notif = app(NotificationService::class);
        $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'staff', 'info', 'Cập nhật nhân sự', "Cập nhật Quản trị viên: {$admin->full_name}", "Trạng thái: {$admin->status}", null, '/admin/staff');
        $notif->notifyUser(\App\Enums\UserRole::ADMIN->value, (string) $admin->id, 'staff', 'info', 'Hồ sơ cá nhân', 'Thông tin tài khoản Quản trị viên của bạn vừa được cập nhật', "Trạng thái: {$admin->status}", null, '/admin/dashboard');

        return $admin;
    }

    /**
     * Xóa mềm (Soft Delete) tài khoản Quản trị viên.
     * Cấm tự xóa tài khoản của chính mình.
     * Cấm xóa Quản trị viên cấp cao (Super Admin) duy nhất còn lại của hệ thống.
     *
     * @param string $id
     * @param Admin $currentAdmin
     * @return bool
     * @throws BusinessException
     */
    public function deleteAdmin(string $id, Admin $currentAdmin): bool
    {
        if ($currentAdmin->id === $id) {
            throw new BusinessException('Không được phép tự xóa tài khoản quản trị viên của chính mình.', 422);
        }

        $admin = Admin::findOrFail($id);

        if ($admin->is_super_admin) {
            $otherActiveSuperAdmins = Admin::where('is_super_admin', true)
                ->where('status', 'ACTIVE')
                ->where('id', '!=', $id)
                ->count();

            if ($otherActiveSuperAdmins < 1) {
                throw new BusinessException('Không thể xóa Quản trị viên cấp cao (Super Admin) duy nhất còn lại của hệ thống.', 422);
            }
        }

        $adminName = $admin->full_name;
        $adminEmail = $admin->email;
        $deleted = (bool) $admin->delete();
        if ($deleted) {
            app(NotificationService::class)->notifyRole(\App\Enums\UserRole::ADMIN->value, 'staff', 'warning', 'Xóa nhân sự', "Đã xóa tài khoản Quản trị viên: {$adminName}", $adminEmail, null, '/admin/staff');
        }

        return $deleted;
    }

    /**
     * Cấp lại mật khẩu cho tài khoản Quản trị viên (Admin-Assisted Reset).
     *
     * @param string $id
     * @param Admin $actor
     * @return string Mật khẩu ngẫu nhiên mới sinh ra (chuỗi thuần)
     */
    public function adminResetPassword(string $id, Admin $actor): string
    {
        [$admin, $newPassword] = DB::transaction(function () use ($id, $actor) {
            $admin = Admin::findOrFail($id);

            $newPassword = PasswordHelper::generateSecurePassword(10, 'Ad@');

            $admin->update([
                'password' => Hash::make($newPassword),
            ]);

            // Thu hồi toàn bộ Sanctum tokens phiên cũ để chặn truy cập trái phép
            $admin->tokens()->delete();

            $notif = app(NotificationService::class);
            $notif->notifyUser(\App\Enums\UserRole::ADMIN->value, (string) $admin->id, 'staff', 'warning', 'Cấp lại mật khẩu', 'Mật khẩu tài khoản Quản trị viên vừa được cấp lại', 'Vui lòng đổi lại mật khẩu sau khi đăng nhập', null, '/admin/dashboard');
            $notif->notifyRole(\App\Enums\UserRole::ADMIN->value, 'staff', 'info', 'Bảo mật nhân sự', "Đã cấp lại mật khẩu cho Admin: {$admin->full_name}", $admin->email, null, '/admin/staff');

            return [$admin, $newPassword];
        });

        app(NotificationService::class)->sendSafely(
            $admin,
            new AdminCredentialNotification(
                plainPassword: $newPassword,
                isSuperAdmin: (bool) $admin->is_super_admin,
                isReset: true
            ),
            'AdminResetCredentialNotification'
        );

        return $newPassword;
    }
}

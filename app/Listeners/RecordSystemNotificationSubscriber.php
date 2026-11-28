<?php

namespace App\Listeners;

use App\Enums\UserRole;
use App\Events\BuildingAssignedToStaffEvent;
use App\Events\BuildingStaffRemovedEvent;
use App\Events\ContractStatusChangedEvent;
use App\Events\LeadAssignedToSalesEvent;
use App\Events\LeadPendingAssignmentEvent;
use App\Events\TicketCreatedEvent;
use App\Services\NotificationService;
use Illuminate\Events\Dispatcher;

/**
 * Lắng nghe đồng bộ toàn bộ các Domain Events trong hệ thống
 * và ghi nhận thông báo vào trung tâm thông báo chung (system_notifications) cho từng Role.
 */
class RecordSystemNotificationSubscriber
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function onBuildingAssigned(BuildingAssignedToStaffEvent $event): void
    {
        $roleVal = $event->role instanceof UserRole ? $event->role->value : (string) $event->role;
        $roleMap = match (strtolower($roleVal)) {
            'pm', 'property_manager' => UserRole::PROPERTY_MANAGER->value,
            'sale', 'sales'          => UserRole::SALES->value,
            'accountant'             => UserRole::ACCOUNTANT->value,
            default                  => $roleVal,
        };

        $this->notificationService->notifyUser(
            role: $roleMap,
            userId: $event->staffId,
            category: 'assignment',
            type: 'info',
            badgeText: 'Phân công tòa nhà',
            title: "Bạn vừa được phân công phụ trách: {$event->building->name}",
            subtitle: "Mã tòa nhà: {$event->building->building_code} • {$event->building->address}",
            buildingId: (string) $event->building->id
        );
    }

    public function onBuildingRemoved(BuildingStaffRemovedEvent $event): void
    {
        $roleVal = $event->role instanceof UserRole ? $event->role->value : (string) $event->role;
        $roleMap = match (strtolower($roleVal)) {
            'pm', 'property_manager' => UserRole::PROPERTY_MANAGER->value,
            'sale', 'sales'          => UserRole::SALES->value,
            'accountant'             => UserRole::ACCOUNTANT->value,
            default                  => $roleVal,
        };

        $this->notificationService->notifyUser(
            role: $roleMap,
            userId: $event->staffId,
            category: 'assignment',
            type: 'warning',
            badgeText: 'Thay đổi phân công',
            title: "Đã gỡ quyền phụ trách tòa nhà: {$event->building->name}",
            subtitle: "Mã tòa nhà: {$event->building->building_code}",
            buildingId: null
        );
    }

    public function onLeadAssigned(LeadAssignedToSalesEvent $event): void
    {
        $lead = $event->lead->loadMissing('building');
        if (!$lead->assigned_sales_id) {
            return;
        }

        $bName = $lead->building?->name ?? 'Tòa nhà văn phòng';
        $this->notificationService->notifyUser(
            role: UserRole::SALES->value,
            userId: (string) $lead->assigned_sales_id,
            category: 'lead',
            type: 'success',
            badgeText: 'Lead mới được giao',
            title: "Khách tiềm năng mới: " . ($lead->company_name ?: $lead->contact_full_name),
            subtitle: "Tòa nhà: {$bName} • SĐT: {$lead->phone}",
            buildingId: $lead->building_id ? (string) $lead->building_id : null,
            actionUrl: '/sales/leads'
        );
    }

    public function onLeadPending(LeadPendingAssignmentEvent $event): void
    {
        $lead = $event->lead->loadMissing('building');
        $bName = $lead->building?->name ?? 'Tòa nhà văn phòng';

        $this->notificationService->notifyRole(
            role: UserRole::ADMIN->value,
            category: 'lead',
            type: 'warning',
            badgeText: 'Lead chờ phân bổ',
            title: "Lead chưa có Sales tiếp nhận: " . ($lead->company_name ?: $lead->contact_full_name),
            subtitle: "Tòa nhà: {$bName} • SĐT: {$lead->phone}",
            buildingId: $lead->building_id ? (string) $lead->building_id : null,
            actionUrl: '/admin/leads'
        );
    }

    public function onTicketCreated(TicketCreatedEvent $event): void
    {
        $ticket = $event->ticket->loadMissing(['building', 'tenant']);
        $bName = $ticket->building?->name ?? 'Tòa nhà';
        $tName = $ticket->tenant?->company_name ?? 'Khách thuê';

        $this->notificationService->notifyRole(
            role: UserRole::ADMIN->value,
            category: 'ticket',
            type: 'warning',
            badgeText: 'Ticket mới',
            title: "{$ticket->ticket_code}: {$ticket->title}",
            subtitle: "{$tName} • {$bName}",
            buildingId: (string) $ticket->building_id,
            actionUrl: '/admin/tickets'
        );

        $this->notificationService->notifyBuildingManagers(
            buildingId: (string) $ticket->building_id,
            category: 'ticket',
            type: 'warning',
            badgeText: 'Sự cố mới',
            title: "{$ticket->ticket_code}: {$ticket->title}",
            subtitle: "{$tName} • {$bName}",
            actionUrl: '/pm/tickets'
        );
    }

    public function onContractStatusChanged(ContractStatusChangedEvent $event): void
    {
        $contract = $event->contract->loadMissing(['building', 'tenant']);
        $code = $contract->contract_number ?? 'HĐ';
        $bName = $contract->building?->name ?? 'Tòa nhà';
        $tName = $contract->tenant?->company_name ?? 'Khách thuê';

        [$badge, $type, $titlePrefix] = match ($event->action) {
            'SIGNED'     => ['Hợp đồng đã ký', 'success', "Hợp đồng {$code} đã được kích hoạt (ACTIVE)"],
            'RENEWED'    => ['Gia hạn hợp đồng', 'info', "Hợp đồng {$code} vừa được gia hạn"],
            'TERMINATED' => ['Thanh lý hợp đồng', 'warning', "Hợp đồng {$code} đã được thanh lý"],
            'REJECTED'   => ['Hủy / Từ chối HĐ', 'error', "Hợp đồng dự thảo {$code} đã bị hủy"],
            default      => ['Cập nhật hợp đồng', 'info', "Hợp đồng {$code} vừa cập nhật trạng thái"],
        };

        $sub = "{$tName} • {$bName}";

        $this->notificationService->notifyRole(UserRole::ADMIN->value, 'contract', $type, $badge, $titlePrefix, $sub, (string) $contract->building_id, '/admin/contracts');
        $this->notificationService->notifyBuildingManagers((string) $contract->building_id, 'contract', $type, $badge, $titlePrefix, $sub, '/pm/contracts');
        if (in_array($event->action, ['SIGNED', 'RENEWED', 'TERMINATED'], true)) {
            $this->notificationService->notifyBuildingAccountants((string) $contract->building_id, 'contract', $type, $badge, $titlePrefix, $sub, '/accountant/contracts');
        }

        if ($contract->created_by_sales_id) {
            $this->notificationService->notifyUser(UserRole::SALES->value, (string) $contract->created_by_sales_id, 'contract', $type, $badge, $titlePrefix, $sub, (string) $contract->building_id, '/sales/contracts');
        }

        if ($contract->tenant_id && in_array($event->action, ['SIGNED', 'RENEWED', 'TERMINATED'], true)) {
            $this->notificationService->notifyUser(UserRole::TENANT->value, (string) $contract->tenant_id, 'contract', $type, $badge, $titlePrefix, $sub, (string) $contract->building_id, '/tenant/portal?tab=workspace');
        }
    }

    public function subscribe(Dispatcher $events): array
    {
        return [
            BuildingAssignedToStaffEvent::class => 'onBuildingAssigned',
            BuildingStaffRemovedEvent::class    => 'onBuildingRemoved',
            LeadAssignedToSalesEvent::class     => 'onLeadAssigned',
            LeadPendingAssignmentEvent::class   => 'onLeadPending',
            TicketCreatedEvent::class           => 'onTicketCreated',
            ContractStatusChangedEvent::class   => 'onContractStatusChanged',
        ];
    }
}

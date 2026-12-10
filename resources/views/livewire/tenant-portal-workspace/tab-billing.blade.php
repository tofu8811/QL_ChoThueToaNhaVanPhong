        <!-- TAB 2: THÔNG BÁO CƯỚC & ĐÓNG PHÍ -->
            <div class="filament-page-header lw-tp-page-head">
                <div>
                    <div class="filament-breadcrumbs lw-tm-breadcrumbs">Cổng khách thuê / Tài chính</div>
                    <h1 class="filament-page-title lw-tm-title">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Lịch Sử Thông Báo Phí & Công Nợ
                    </h1>
                </div>
            </div>

            <div class="filament-card lw-tp-card">
                <div class="lw-tm-table-scroll">
                    <table class="mo-table lw-tm-table">
                        <thead>
                            <tr class="lw-tm-thead-tr">
                                <th class="lw-tm-th">Mã Phiếu Cước</th>
                                <th class="lw-tm-th">Kỳ Cước</th>
                                <th class="lw-tm-th">Tòa Nhà</th>
                                <th class="lw-tm-th">Tổng Tiền (VNĐ)</th>
                                <th class="lw-tm-th">Hạn Nộp</th>
                                <th class="lw-tm-th">Trạng Thái</th>
                                <th class="lw-tm-th lw-tm-th--right">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDebitNotes as $dn)
                                @php
                                    $st = is_object($dn->status) ? ($dn->status->value ?? 'PENDING') : $dn->status;
                                    $badge = match($st) {
                                        'PAID' => 'success',
                                        'OVERDUE' => 'danger',
                                        default => 'warning',
                                    };
                                @endphp
                                <tr class="lw-tm-tr">
                                    <td class="lw-tm-td">
                                        <strong class="lw-tm-code">{{ $dn->debit_note_code }}</strong>
                                    </td>
                                    <td class="lw-tm-td">
                                        <strong>Tháng {{ $dn->billing_month }}/{{ $dn->billing_year }}</strong>
                                    </td>
                                    <td class="lw-tm-td">
                                        {{ $dn->building?->name }}
                                    </td>
                                    <td class="lw-tm-td">
                                        <strong class="lw-tp-bill-amt">{{ number_format($dn->total_amount, 0, ',', '.') }} đ</strong>
                                    </td>
                                    <td class="lw-tm-td">
                                        {{ $dn->due_date ? \Carbon\Carbon::parse($dn->due_date)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="lw-tm-td">
                                        <span class="badge-filament {{ $badge }}">
                                            {{ $st === 'PAID' ? 'Đã thanh toán' : ($st === 'OVERDUE' ? 'Quá hạn' : 'Chờ thanh toán') }}
                                        </span>
                                    </td>
                                    <td class="lw-tm-td lw-tm-td--right">
                                        <button wire:click="openDebitModal('{{ $dn->id }}')" class="btn-mo-orange lw-tp-bill-btn">
                                            <i class="fa-solid fa-list-check"></i> Chi Tiết
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="lw-tm-empty-td">
                                        <i class="fa-solid fa-file-invoice lw-tm-empty-icon"></i>
                                        Chưa có thông báo cước nào phát hành cho doanh nghiệp.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


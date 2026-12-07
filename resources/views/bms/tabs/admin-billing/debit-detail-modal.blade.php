<!-- MODAL READ-ONLY: CHI TIẾT PHIẾU BÁO CƯỚC (DỮ LIỆU THẬT TỪ DB) -->
<div id="modal-admin-debit-detail" class="mo-modal bms-ab-modal-backdrop" style="display:none;" onclick="if(event.target===this) closeAdminDebitDetailModal()">
  <div class="bms-ab-modal-box">
    <div class="bms-ab-modal-head">
      <div>
        <div class="bms-ab-modal-title-row">
          <h3 id="adm-dn-code" class="bms-ab-modal-code">DN-0000</h3>
          <span id="adm-dn-status-badge" class="mo-badge warning">---</span>
        </div>
        <p id="adm-dn-subtitle" class="bms-ab-modal-sub">---</p>
      </div>
      <button type="button" class="bms-ab-modal-close" onclick="closeAdminDebitDetailModal()">&times;</button>
    </div>

    <div class="bms-ab-modal-info-grid">
      <div><span class="bms-ab-modal-lbl">Loại phiếu:</span><br><strong id="adm-dn-type">---</strong></div>
      <div><span class="bms-ab-modal-lbl">Hợp đồng căn cứ:</span><br><strong id="adm-dn-contract" class="bms-dash-alert-meta--mono">---</strong></div>
      <div><span class="bms-ab-modal-lbl">Ngày phát hành:</span><br><strong id="adm-dn-issue-date">---</strong></div>
      <div><span class="bms-ab-modal-lbl">Hạn thanh toán:</span><br><strong id="adm-dn-due-date">---</strong></div>
    </div>

    <h4 class="bms-ab-modal-sec-title">Chi tiết các khoản cước (Debit Note Details)</h4>
    <div class="table-responsive bms-ab-modal-table-wrap">
      <table class="mo-table bms-ab-modal-table">
        <thead>
          <tr>
            <th>Hạng mục</th>
            <th>Diễn giải</th>
            <th class="bms-th-right">SL</th>
            <th class="bms-th-right">Đơn giá</th>
            <th class="bms-th-right">Thành tiền</th>
          </tr>
        </thead>
        <tbody id="adm-dn-details-body"></tbody>
      </table>
    </div>

    <div class="bms-ab-modal-summary-grid">
      <div><span class="bms-ab-modal-sum-lbl">Trước VAT:</span><br><strong id="adm-dn-sub">0 đ</strong></div>
      <div><span class="bms-ab-modal-sum-lbl">Thuế VAT (<span id="adm-dn-vat-pct">10</span>%):</span><br><strong id="adm-dn-vat">0 đ</strong></div>
      <div><span class="bms-ab-modal-sum-lbl--navy">Tổng phải thu:</span><br><strong id="adm-dn-total" class="bms-ab-modal-sum-val--blue">0 đ</strong></div>
      <div><span class="bms-ab-modal-sum-lbl--emerald">Đã thu / Còn nợ:</span><br><strong id="adm-dn-paid-rem" class="bms-ab-modal-sum-val--emerald">0 đ</strong></div>
    </div>

    <h4 class="bms-ab-modal-sec-title">Lịch sử giao dịch thanh toán (Payment Transactions)</h4>
    <div id="adm-dn-payments-box" class="bms-ab-modal-payments"></div>

    <div class="bms-ab-modal-foot">
      <button type="button" class="btn-mo-outline" onclick="closeAdminDebitDetailModal()">Đóng</button>
    </div>
  </div>
</div>


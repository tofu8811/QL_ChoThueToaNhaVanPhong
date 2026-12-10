<script>
  window.SERVER_BUILDINGS = @json($serverBuildings ?? []);
  window.SERVER_STAFF = @json($serverStaff ?? []);
  window.DEFAULT_PASSWORD = @json(\App\Helpers\PasswordHelper::DEFAULT_PASSWORD);
  window.LEASING_CONFIG = {
    vatRate: {{ (float) config('leasing.vat_rate', 0.10) }},
    vatPercent: {{ (float) (config('leasing.vat_rate', 0.10) * 100) }},
    depositMonths: {{ (int) config('leasing.deposit_months', 3) }},
    defaultPaymentCycle: {{ (int) config('leasing.default_payment_cycle', 1) }},
    defaultPaymentDueDay: {{ (int) config('leasing.default_payment_due_day', 5) }},
    defaultServiceFeeSqm: {{ (float) config('leasing.default_service_fee_sqm', 150000) }}
  };
</script>

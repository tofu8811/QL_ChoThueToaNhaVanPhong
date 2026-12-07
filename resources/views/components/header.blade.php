    @php
      $hnInfo = $headerLocations['hanoi'] ?? ['count' => 0, 'districts' => [], 'wards' => [], 'col1' => [], 'col2' => [], 'col3' => []];
      $hnCount = $hnInfo['count'] ?? 0;
      $hnDistricts = $hnInfo['districts'] ?? [];
      $hnCol1 = $hnInfo['col1'] ?? [];
      $hnCol2 = $hnInfo['col2'] ?? [];
      $hnCol3 = $hnInfo['col3'] ?? [];
      $isHnActive = (request('province') === '1' || request('province_code') === '1');

      $hcmInfo = $headerLocations['hcm'] ?? ['count' => 0, 'districts' => [], 'wards' => [], 'col1' => [], 'col2' => [], 'col3' => []];
      $hcmCount = $hcmInfo['count'] ?? 0;
      $hcmDistricts = $hcmInfo['districts'] ?? [];
      $hcmCol1 = $hcmInfo['col1'] ?? [];
      $hcmCol2 = $hcmInfo['col2'] ?? [];
      $hcmCol3 = $hcmInfo['col3'] ?? [];
      $isHcmActive = (request('province') === '79' || request('province_code') === '79' || (!request()->has('province') && request()->has('district')));

      $dnInfo = $headerLocations['danang'] ?? ['count' => 0, 'districts' => [], 'wards' => [], 'col1' => [], 'col2' => [], 'col3' => []];
      $dnCount = $dnInfo['count'] ?? 0;
      $dnDistricts = $dnInfo['districts'] ?? [];
      $dnCol1 = $dnInfo['col1'] ?? [];
      $dnCol2 = $dnInfo['col2'] ?? [];
      $dnCol3 = $dnInfo['col3'] ?? [];
      $isDnActive = (request('province') === '48' || request('province_code') === '48');

      $otherProvinces = $headerLocations['other_provinces'] ?? [];
      $otherList = is_array($otherProvinces) ? $otherProvinces : (is_iterable($otherProvinces) ? $otherProvinces : []);
      $isOtherActive = request()->has('province') && !in_array(request('province'), ['1', '79', '48']);
      $isGradeActive = request()->has('grade') || (request()->has('price') && in_array(request('price'), ['under500k', 'under20']));
      $totalNationwide = $headerLocations['total_nationwide'] ?? 22;

      $formatDistSubtext = function (?string $dist) {
          if (!$dist) return '';
          if (preg_match('/^Quận\s+(\d+)$/ui', $dist, $m)) {
              return 'Q.' . $m[1];
          }
          return trim(preg_replace('/^(Quận|Huyện|Thành phố)\s+/ui', '', $dist));
      };
    @endphp

@include('components.header.desktop-nav')
@include('components.header.mobile-drawer')
    <script src="{{ asset('js/portal/header-nav.js') }}"></script>

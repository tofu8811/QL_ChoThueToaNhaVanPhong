<?php

namespace Tests\Feature;

use App\Models\Province;
use App\Services\LocationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProvinceDistrictsResolutionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Province::create([
            'code' => 24,
            'name' => 'Thành phố Bắc Ninh',
            'slug' => 'thanh-pho-bac-ninh',
            'division_type' => 'thành phố trung ương',
            'codename' => 'bac_ninh',
            'phone_code' => 222,
        ]);

        Province::create([
            'code' => 79,
            'name' => 'Thành phố Hồ Chí Minh',
            'slug' => 'thanh-pho-ho-chi-minh',
            'division_type' => 'thành phố trung ương',
            'codename' => 'ho_chi_minh',
            'phone_code' => 28,
        ]);
    }

    /**
     * Kiểm tra API GET /api/v1/provinces/{code} trả về đầy đủ districts và geo_details.
     */
    public function test_api_provinces_show_returns_districts(): void
    {
        $response = $this->getJson('/api/v1/provinces/24');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.province.code', 24)
            ->assertJsonPath('data.province.name', 'Thành phố Bắc Ninh')
            ->assertJsonStructure([
                'data' => [
                    'province',
                    'geo_details',
                    'districts',
                ],
            ]);

        $districts = $response->json('data.districts');
        $this->assertIsArray($districts);
        $this->assertNotEmpty($districts);
        // Kiểm tra chứa các quận/huyện chính thức của Bắc Ninh
        $this->assertContains('Thành phố Bắc Ninh', $districts);
        $this->assertContains('Thành phố Từ Sơn', $districts);
        $this->assertContains('Huyện Yên Phong', $districts);

        // Đảm bảo TUYỆT ĐỐI không chứa dummy fallback
        $this->assertNotContains('Quận trung tâm', $districts);
        $this->assertNotContains('Huyện ngoại thành', $districts);
    }

    /**
     * Kiểm tra file cache geo được tạo và lưu trữ trên disk local.
     */
    public function test_geo_json_file_is_stored_on_disk(): void
    {
        $locationService = app(LocationService::class);
        $data = $locationService->getProvinceGeoData(24);

        $this->assertNotEmpty($data['areas']);
        $this->assertTrue(Storage::disk('local')->exists("geo/province_24.json"));

        $cachedContent = json_decode(Storage::disk('local')->get("geo/province_24.json"), true);
        $this->assertEquals('Thành phố Bắc Ninh', $cachedContent['province_name']);
        $this->assertContains('Thành phố Bắc Ninh', $cachedContent['areas']);
    }

    /**
     * Kiểm tra TP.HCM trả về danh sách quận/huyện chuẩn sau sáp nhập (có TP Thủ Đức, không còn Quận 2, Quận 9).
     */
    public function test_api_hcm_returns_merged_administrative_units(): void
    {
        $response = $this->getJson('/api/v1/provinces/79');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.province.code', 79)
            ->assertJsonPath('data.province.name', 'Thành phố Hồ Chí Minh');

        $districts = $response->json('data.districts');
        $this->assertIsArray($districts);
        $this->assertNotEmpty($districts);

        // Đảm bảo có đơn vị sau sáp nhập
        $this->assertContains('Thành phố Thủ Đức', $districts);
        $this->assertContains('Quận 1', $districts);
        $this->assertContains('Quận Bình Thạnh', $districts);
        $this->assertContains('Huyện Bình Chánh', $districts);
        // Đơn vị sáp nhập từ Bình Dương và Bà Rịa - Vũng Tàu theo đề án 34 tỉnh thành
        $this->assertContains('Thành phố Thủ Dầu Một', $districts);
        $this->assertContains('Thành phố Dĩ An', $districts);
        $this->assertContains('Thành phố Vũng Tàu', $districts);
        $this->assertContains('Thị xã Phú Mỹ', $districts);

        // Đảm bảo KHÔNG còn các quận cũ trước sáp nhập
        $this->assertNotContains('Quận 2', $districts);
        $this->assertNotContains('Quận 9', $districts);
        $this->assertNotContains('Quận Thủ Đức', $districts);
    }

    /**
     * Kiểm tra API GET /api/v1/provinces/{code} trả về mảng wards cho mô hình form 2 cấp.
     */
    public function test_api_provinces_show_returns_wards_list(): void
    {
        $response = $this->getJson('/api/v1/provinces/79');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'province',
                    'districts',
                    'wards',
                ],
            ]);

        $wards = $response->json('data.wards');
        $this->assertIsArray($wards);
        $this->assertNotEmpty($wards);

        // Kiểm tra cấu trúc mỗi ward gồm code, name, display_label, district_hint
        $firstWard = $wards[0];
        $this->assertArrayHasKey('code', $firstWard);
        $this->assertArrayHasKey('name', $firstWard);
        $this->assertArrayHasKey('display_label', $firstWard);
        $this->assertArrayHasKey('district_hint', $firstWard);
    }

    /**
     * Kiểm tra hàm resolveDistrictFromWard suy diễn tự động chính xác theo phường mới.
     */
    public function test_location_service_resolves_district_from_ward_correctly(): void
    {
        $locationService = app(LocationService::class);

        // Phường trung tâm TP.HCM
        $dist1 = $locationService->resolveDistrictFromWard(79, 'Phường Sài Gòn');
        $this->assertEquals('Quận 1', $dist1);

        // Phường khu vực Bình Dương sáp nhập
        $dist2 = $locationService->resolveDistrictFromWard(79, 'Phường Thủ Dầu Một');
        $this->assertEquals('Thành phố Thủ Dầu Một', $dist2);

        // Phường khu vực Vũng Tàu sáp nhập
        $dist3 = $locationService->resolveDistrictFromWard(79, 'Phường Vũng Tàu');
        $this->assertEquals('Thành phố Vũng Tàu', $dist3);
    }
}

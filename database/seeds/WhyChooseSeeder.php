<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WhyChooseSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('why_chooses')->truncate();
        DB::table('why_chooses')->insert([
            [
                'title' => 'Tư vấn thiết kế',
                'description' => 'Khảo sát hiện trạng và đưa ra giải pháp nhôm kính hiện đại, tối ưu cho nhà phố, biệt thự và công trình.',
                'image' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/cd288e7f-aa8e-46e2-fa2e-fc3936959200/public',
                'link' => '',
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Gia công tại xưởng',
                'description' => 'Sản xuất gia công cửa, vách kính, mặt dựng theo bản vẽ, kiểm soát chất lượng từng công đoạn.',
                'image' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/0bfc2f25-fcbe-42f9-2e07-e9cce7701100/public',
                'link' => '',
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Thi công chuyên nghiệp',
                'description' => 'Đội ngũ kỹ thuật lắp đặt cửa nhôm kính, vách kính, mái kính đúng kỹ thuật và đúng tiến độ.',
                'image' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/efe311d7-d62c-43c2-41ac-3d45a087a400/public',
                'link' => '',
                'sort' => 3,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Vật liệu chuẩn hệ',
                'description' => 'Sử dụng nhôm hệ Xingfa, kính cường lực, gioăng EPDM và phụ kiện đồng bộ cho độ bền công trình.',
                'image' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/b4ac4ed2-bc57-4620-9ccf-402f3968c400/public',
                'link' => '',
                'sort' => 4,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Theo từng công trình',
                'description' => 'Gia công theo kích thước thực tế, tối ưu lấy sáng, cách âm và thẩm mỹ mặt tiền.',
                'image' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/6a64bd8b-aec6-4a99-1214-787aabd48200/public',
                'link' => '',
                'sort' => 5,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Bảo hành đồng hành',
                'description' => 'Hỗ trợ bảo trì, bảo hành sau thi công, đồng hành cùng chủ đầu tư, doanh nghiệp lâu dài.',
                'image' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/b67bff80-1dfd-4485-52c4-0d8610b05200/public',
                'link' => '',
                'sort' => 6,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutHighlightSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('about_highlights')->truncate();
        DB::table('about_highlights')->insert([
            [
                'title' => 'Tư vấn thiết kế xây dựng',
                'description' => 'Khảo sát hiện trạng và đưa ra giải pháp nhôm kính hiện đại, tối ưu, phù hợp với từng công trình.',
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Sản xuất gia công tại xưởng',
                'description' => 'Cải tiến công nghệ, kiểm soát chất lượng sản xuất để đảm bảo độ chính xác, thẩm mỹ và độ bền sản phẩm.',
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Thi công nhôm kính chuyên nghiệp',
                'description' => 'Đội ngũ kỹ thuật thi công cửa, vách kính, mặt dựng nhôm kính đúng kỹ thuật và đúng tiến độ.',
                'sort' => 3,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Đồng hành bền vững',
                'description' => 'Tận tâm trong dịch vụ, đồng hành cùng chủ đầu tư, doanh nghiệp từ thiết kế đến hoàn thiện và bảo trì công trình.',
                'sort' => 4,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

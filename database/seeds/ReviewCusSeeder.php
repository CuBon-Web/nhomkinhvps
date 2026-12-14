<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewCusSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $json = JSON_UNESCAPED_UNICODE;

        $reviews = [
            [
                'name' => 'Nguyễn Minh Tuấn',
                'position' => 'Chủ nhà phố Tân Bình',
                'content' => 'VPS tư vấn hệ Xingfa rõ ràng, gia công đúng kích thước. Cửa đi và cửa sổ lắp đẹp, kín gió, đúng tiến độ bàn giao.',
                'avatar' => 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Trần Thu Trang',
                'position' => 'Chủ biệt thự Thủ Đức',
                'content' => 'Lan can kính và cầu thang làm chắc chắn, thẩm mỹ. Đội thi công gọn gàng, hỗ trợ chỉnh sửa chi tiết sau lắp rất tận tâm.',
                'avatar' => 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Lê Quốc Huy',
                'position' => 'Quản lý văn phòng quận 7',
                'content' => 'Vách kính văn phòng và cửa thủy lực hoàn thiện nhanh. Không gian sáng, cách âm tốt, báo giá minh bạch từ đầu.',
                'avatar' => 'https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Phạm Hoàng Nam',
                'position' => 'Chủ đầu tư mặt dựng',
                'content' => 'Mặt dựng Stick và kính Low-E thi công đúng kỹ thuật. VPS kiểm soát chất lượng từng công đoạn, bàn giao sạch sẽ.',
                'avatar' => 'https://images.pexels.com/photos/614810/pexels-photo-614810.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Đỗ Thị Mai',
                'position' => 'Chủ showroom Cầu Giấy',
                'content' => 'Cửa kính lùa ray treo và vách mặt tiền shop rất ưng. Mở rộng không gian trưng bày, phụ kiện vận hành êm.',
                'avatar' => 'https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Hoàng Văn Đức',
                'position' => 'Chủ nhà phố Gò Vấp',
                'content' => 'Mái kính giếng trời chống dột tốt, lấy sáng đều. Từ khảo sát đến bảo hành đều chuyên nghiệp, đáng tin cậy.',
                'avatar' => 'https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
        ];

        DB::table('reviewcus')->truncate();

        foreach ($reviews as $review) {
            DB::table('reviewcus')->insert([
                'name' => json_encode([['lang_code' => 'vi', 'content' => $review['name']]], $json),
                'position' => json_encode([['lang_code' => 'vi', 'content' => $review['position']]], $json),
                'content' => json_encode([['lang_code' => 'vi', 'content' => $review['content']]], $json),
                'status' => 1,
                'avatar' => $review['avatar'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}

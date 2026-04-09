<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        static $emailCounter = 0;
        
        $vietnameseNames = [
            'Nguyễn Văn An', 'Trần Thị Bình', 'Lê Văn Cường', 'Phạm Thị Dung', 
            'Hoàng Văn Đạt', 'Vũ Thị Hà', 'Đặng Văn Hải', 'Bùi Thị Hạnh',
            'Đỗ Văn Hiếu', 'Hồ Thị Hoa', 'Ngô Văn Hùng', 'Dương Thị Hương',
            'Lý Văn Khánh', 'Nguyễn Thị Lan', 'Trần Văn Long', 'Lê Thị Mai',
            'Phạm Văn Minh', 'Hoàng Thị Ngọc', 'Vũ Văn Nam', 'Đặng Thị Phương'
        ];
        
        $name = $this->faker->randomElement($vietnameseNames);
        
        // Đảm bảo email unique tuyệt đối
        $emailCounter++;
        $emailBase = strtolower(str_replace(' ', '.', $name));
        $emailBase = $this->removeAccents($emailBase);
        $email = $emailBase . '.' . time() . '.' . $emailCounter . '@example.com';
        
        return [
            'name' => $name,
            'email' => $email,
        ];
    }
    
    private function removeAccents($str)
    {
        $accents = [
            'á' => 'a', 'à' => 'a', 'ả' => 'a', 'ã' => 'a', 'ạ' => 'a',
            'ă' => 'a', 'ắ' => 'a', 'ằ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a', 'ặ' => 'a',
            'â' => 'a', 'ấ' => 'a', 'ầ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a', 'ậ' => 'a',
            'đ' => 'd', 'Đ' => 'd',
            'é' => 'e', 'è' => 'e', 'ẻ' => 'e', 'ẽ' => 'e', 'ẹ' => 'e',
            'ê' => 'e', 'ế' => 'e', 'ề' => 'e', 'ể' => 'e', 'ễ' => 'e', 'ệ' => 'e',
            'í' => 'i', 'ì' => 'i', 'ỉ' => 'i', 'ĩ' => 'i', 'ị' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ỏ' => 'o', 'õ' => 'o', 'ọ' => 'o',
            'ô' => 'o', 'ố' => 'o', 'ồ' => 'o', 'ổ' => 'o', 'ỗ' => 'o', 'ộ' => 'o',
            'ơ' => 'o', 'ớ' => 'o', 'ờ' => 'o', 'ở' => 'o', 'ỡ' => 'o', 'ợ' => 'o',
            'ú' => 'u', 'ù' => 'u', 'ủ' => 'u', 'ũ' => 'u', 'ụ' => 'u',
            'ư' => 'u', 'ứ' => 'u', 'ừ' => 'u', 'ử' => 'u', 'ữ' => 'u', 'ự' => 'u',
            'ý' => 'y', 'ỳ' => 'y', 'ỷ' => 'y', 'ỹ' => 'y', 'ỵ' => 'y',
        ];
        
        return strtr($str, $accents);
    }
}
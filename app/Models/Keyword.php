<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keyword extends Model
{
    use HasFactory;

    protected $table = 'keyword';

    protected $fillable = ['keyword', 'search_count'];

    /**
     * Lưu từ khóa tìm kiếm vào cơ sở dữ liệu và tăng số lần tìm kiếm nếu từ khóa đã tồn tại.
     *
     * @param string $keyword
     * @return void
     */
    public static function storeSearchKeyword($keyword)
    {
        // Loại bỏ khoảng trắng và chuyển sang chữ thường để đảm bảo nhất quán
        $keyword = strtolower(trim($keyword));

        // Kiểm tra xem từ khóa đã có trong cơ sở dữ liệu chưa
        $searchKeyword = self::where('keyword', $keyword)->first();

        if ($searchKeyword) {
            // Nếu đã có, tăng số lần tìm kiếm
            $searchKeyword->increment('search_count');
        } else {
            // Nếu chưa có, tạo mới
            self::create([
                'keyword'      => $keyword,
                'search_count' => 1,
            ]);
        }
    }

    /**
     * Lấy các từ khóa tìm kiếm phổ biến nhất.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getTopSearchKeywords($limit = 10)
    {
        return self::orderBy('search_count', 'desc')
            ->take($limit)
            ->get();
    }
}

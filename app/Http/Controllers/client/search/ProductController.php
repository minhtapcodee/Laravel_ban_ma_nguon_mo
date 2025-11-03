<?php

namespace App\Http\Controllers\client\search;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Keyword;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function view(Request $request)
    {
        $query               = Product::with('user')->orderBy('created_at', 'desc');
        $latestProductsQuery = Product::latest();
        $category            = "ALL";
        $type            = "ALL";
        $keyword             = "";

        // Lọc theo danh mục
        if ($request->filled('type') && $request->type !== 'all') {
            // Kiểm tra nếu type là "0" thì vẫn lọc
            $query->where('type', $request->type);
            $latestProductsQuery->where('type', $request->type);

            $type = $request->type;
        }

        if ($request->filled('category') && $request->category !== 'all') {
            // Kiểm tra nếu category là "0" thì vẫn lọc
            $query->where('category', $request->category);
            $latestProductsQuery->where('category', $request->category);

            $category = $request->category;
        }

        // Lọc theo từ khóa
        if ($request->has('keyword') && $request->keyword) {
            $query->where('title', 'like', '%' . $request->keyword . '%')
                ->orWhere('short_description', 'like', '%' . $request->keyword . '%');
            $keyword = $request->keyword;
            Keyword::storeSearchKeyword($keyword);
        }

        // Phân trang sản phẩm
        $products       = $query->paginate(12);
        $latestProducts = $latestProductsQuery->paginate(5);

        $more = [
            "category" => $category,
            "type"  => $type,
            "keyword"  => $keyword,
        ];
        return view('client.search.index', compact('products', 'latestProducts', 'more'));
    }

    public function filter(Request $request)
    {
        $query    = Product::query();
        $category = $request->category ?? "ALL";
        $keyword  = $request->keyword ?? "";
    
        // 🔍 Lọc theo UserID
        if ($request->filled('userid')) {
            $query->where('UserID', $request->userid);
        }
    
        // 🔍 Lọc theo từ khóa trong tiêu đề (nếu không phải 'all')
        if ($request->filled('keyword') && strtolower($request->keyword) !== 'all') {
            $query->where('title', 'like', '%' . $request->keyword . '%');
            $keyword = $request->keyword;
            Keyword::storeSearchKeyword($keyword);
        }
    
        // 🔍 Lọc theo danh mục (nếu khác 'all')
        if ($request->filled('category') && strtolower($request->category) !== 'all') {
            $query->where('category', $request->category);
            $category = $request->category;
        }
    
        // 🔍 Lọc theo loại sản phẩm (nếu khác 'all')
        if ($request->filled('type') && strtolower($request->type) !== 'all') {
            $query->where('type', $request->type);
        }
    
        // ======================= ⚡ SẮP XẾP ⚡ =======================
    
        // 🔄 Sắp xếp theo giá (ưu tiên đầu tiên)
        if ($request->filled('price') && in_array($request->price, ['low-to-high', 'high-to-low'])) {
            $query->orderBy('price', $request->price === 'low-to-high' ? 'asc' : 'desc');
        }
    
        // 🕒 Sắp xếp theo ngày đăng
        if ($request->filled('sort_by') && in_array($request->sort_by, ['newest', 'oldest'])) {
            $query->orderBy('created_at', $request->sort_by === 'newest' ? 'desc' : 'asc');
        }
    
        // 🔤 Sắp xếp theo tên
        if ($request->filled('sort_name') && in_array($request->sort_name, ['asc', 'desc'])) {
            $query->orderBy('title', $request->sort_name);
        }
    
        // 👀 Sắp xếp theo lượt xem
        if ($request->filled('view_sort') && in_array($request->view_sort, ['most_view', 'least_view'])) {
            $query->orderBy('views', $request->view_sort === 'most_view' ? 'desc' : 'asc');
        }
    
        // ======================= ⚡ PHÂN TRANG & KẾT QUẢ ⚡ =======================
    
        $products = $query->paginate(12)->appends($request->except('page'));
    
        // 🎨 Render view danh sách sản phẩm
        $html = view('client.store.partials.product', compact('products'))->render();
    
        // 🔗 Tạo đường dẫn phân trang
        $paginationHtml = $products->withPath(
            $request->filled('userid')
                ? "/store/{$request->userid}/"
                : "/search?category=$category&keyword=$keyword"
        )->links()->render();
    
        return response()->json([
            'status'     => 'success',
            'html'       => $html,
            'pagination' => $paginationHtml,
        ], 200);
    }
    
}

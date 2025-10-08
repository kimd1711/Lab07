<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    private function mockData(): array
    {
        return [
            1 => ['id' => 1, 'title' => 'Giới thiệu Laravel 12', 'body' => 'Nội dung A'],
            2 => ['id' => 2, 'title' => 'Blade Components', 'body' => 'Nội dung B'],
        ];
    }

    private function findMockArticle(int $id): array
    {
        $data = $this->mockData();
        if (isset($data[$id])) {
            return $data[$id];
        }
        abort(404, 'Bài viết không tồn tại');
    }

    private function resolveId($param): int
    {
        if (is_object($param)) {
            if (isset($param->id)) return (int)$param->id;
            if (isset($param->ID)) return (int)$param->ID;
            return (int)$param;
        }
        return (int)$param;
    }

    // -----------------------
    // Actions
    // -----------------------

    public function index()
    {
        $articles = array_values($this->mockData());

        $breadcrumbs = [
            'Trang chủ' => route('articles.index'),
            'Danh sách bài viết' => ''
        ];

        return view('articles.index', compact('articles','breadcrumbs'));
    }

    public function create()
    {
        $breadcrumbs = [
            'Trang chủ' => route('articles.index'),
            'Danh sách bài viết' => route('articles.index'),
            'Tạo bài viết mới' => ''
        ];

        return view('articles.create', compact('breadcrumbs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string|min:10',
        ]);

        return redirect()->route('articles.index')
            ->with('success', 'Tạo bài viết thành công (demo).');
    }

    public function show($article)
    {
        $id = $this->resolveId($article);
        $a = $this->findMockArticle($id);

        $breadcrumbs = [
            'Trang chủ' => route('articles.index'),
            'Danh sách bài viết' => route('articles.index'),
            "Chi tiết bài viết #$id" => ''
        ];

        return view('articles.show', compact('a','breadcrumbs'));
    }

    public function edit($article)
    {
        $id = $this->resolveId($article);
        $a = $this->findMockArticle($id);

        $breadcrumbs = [
            'Trang chủ' => route('articles.index'),
            'Danh sách bài viết' => route('articles.index'),
            "Sửa bài viết #$id" => ''
        ];

        return view('articles.edit', ['article' => $a, 'breadcrumbs' => $breadcrumbs]);
    }

    public function update(Request $request, $article)
    {
        $id = $this->resolveId($article);

        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string|min:10',
        ]);

        return redirect()->route('articles.index')
            ->with('success', "Cập nhật bài viết #$id thành công (demo).");
    }

    public function destroy($article)
    {
        $id = $this->resolveId($article);

        return redirect()->route('articles.index')
            ->with('success', "Bài viết #$id đã bị xoá (demo)!");
    }
}

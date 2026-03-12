<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $categories = DB::table('categories')
            ->when($q, function ($query) use ($q) {
                $query->where('id', 'like', "%{$q}%")
                      ->orWhere('name', 'like', "%{$q}%")
                      ->orWhere('name_en', 'like', "%{$q}%");
            })
            ->orderByRaw('display_order IS NULL, display_order ASC')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'q'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id' => ['required','string','max:50','unique:categories,id'],
            'name' => ['required','string','max:255'],
            'color' => ['nullable','string','max:20'],
            'icon' => ['nullable','string','max:50'],
            'display_order' => ['nullable','integer','min:0'],

            'name_en' => ['nullable','string','max:255'],
            'name_ja' => ['nullable','string','max:255'],
            'name_zh' => ['nullable','string','max:255'],
            'name_vi' => ['nullable','string','max:255'],
        ]);

        DB::table('categories')->insert([
            ...$data,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.categories.edit', $data['id'])->with('ok', '카테고리가 추가됨');
    }

    public function edit($id)
    {
        $category = DB::table('categories')->where('id', $id)->first();
        abort_if(!$category, 404);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = DB::table('categories')->where('id', $id)->first();
        abort_if(!$category, 404);

        $data = $request->validate([
            // id는 문자열 PK라 수정 막는 게 안전함
            'name' => ['required','string','max:255'],
            'color' => ['nullable','string','max:20'],
            'icon' => ['nullable','string','max:50'],
            'display_order' => ['nullable','integer','min:0'],

            'name_en' => ['nullable','string','max:255'],
            'name_ja' => ['nullable','string','max:255'],
            'name_zh' => ['nullable','string','max:255'],
            'name_vi' => ['nullable','string','max:255'],
        ]);

        DB::table('categories')->where('id', $id)->update([
            ...$data,
            'updated_at' => now(),
        ]);

        return back()->with('ok', '저장됨');
    }

    public function destroy($id)
    {
        // 카테고리 삭제하면 stores.category가 이 id를 참조하고 있을 수 있음
        $inUse = DB::table('stores')->where('category', $id)->exists();
        if ($inUse) {
            return back()->with('ok', '이 카테고리를 쓰는 점포가 있어서 삭제 불가');
        }

        DB::table('categories')->where('id', $id)->delete();

        return redirect()->route('admin.categories.index')->with('ok', '삭제됨');
    }
}

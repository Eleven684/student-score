<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ScoreController extends Controller
{
    // 初始化模拟数据
    private function initData()
    {
        if (!Session::has('scores')) {
            $scores = [
                ['id' => 1, 'name' => '张三', 'score' => 85],
                ['id' => 2, 'name' => '李四', 'score' => 92],
                ['id' => 3, 'name' => '王五', 'score' => 78],
                ['id' => 4, 'name' => '赵六', 'score' => 88],
                ['id' => 5, 'name' => '孙七', 'score' => 95],
                ['id' => 6, 'name' => '周八', 'score' => 67],
                ['id' => 7, 'name' => '吴九', 'score' => 73],
                ['id' => 8, 'name' => '郑十', 'score' => 81],
                ['id' => 9, 'name' => '陈一', 'score' => 90],
                ['id' => 10, 'name' => '林二', 'score' => 86],
                ['id' => 11, 'name' => '黄三', 'score' => 77],
                ['id' => 12, 'name' => '刘四', 'score' => 82],
            ];
            Session::put('scores', $scores);
            Session::put('next_id', 13);
        }
    }

    // 列表页面（带分页和搜索）
    public function index(Request $request)
    {
        $this->initData();

        $scores = Session::get('scores', []);
        $search = $request->input('search', '');
        $perPage = 5;
        $page = $request->input('page', 1);

        // 搜索过滤
        if ($search) {
            $scores = array_filter($scores, function($item) use ($search) {
                return stripos($item['name'], $search) !== false ||
                       stripos((string)$item['score'], $search) !== false;
            });
            $scores = array_values($scores);
        }

        // 分页
        $total = count($scores);
        $lastPage = ceil($total / $perPage);
        $page = max(1, min($page, $lastPage));
        $offset = ($page - 1) * $perPage;
        $items = array_slice($scores, $offset, $perPage);

        // 构建分页对象
        $paginator = (object)[
            'items' => $items,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'lastPage' => $lastPage,
            'hasPages' => $lastPage > 1,
            'onFirstPage' => $page == 1,
            'hasMorePages' => $page < $lastPage,
        ];

        return view('scores', compact('paginator', 'search'));
    }

    // 存储新记录
    public function store(Request $request)
    {
        $this->initData();

        $request->validate([
            'name' => 'required|string|max:50',
            'score' => 'required|integer|min:0|max:100',
        ]);

        $scores = Session::get('scores', []);
        $nextId = Session::get('next_id', 1);

        $scores[] = [
            'id' => $nextId,
            'name' => $request->name,
            'score' => $request->score,
        ];

        Session::put('scores', $scores);
        Session::put('next_id', $nextId + 1);

        return redirect()->route('scores.index')->with('success', '添加成功！');
    }

    // 更新记录
    public function update(Request $request, $id)
    {
        $this->initData();

        $request->validate([
            'name' => 'required|string|max:50',
            'score' => 'required|integer|min:0|max:100',
        ]);

        $scores = Session::get('scores', []);

        foreach ($scores as &$item) {
            if ($item['id'] == $id) {
                $item['name'] = $request->name;
                $item['score'] = $request->score;
                break;
            }
        }

        Session::put('scores', $scores);

        return redirect()->route('scores.index')->with('success', '更新成功！');
    }

    // 删除记录
    public function destroy($id)
    {
        $this->initData();

        $scores = Session::get('scores', []);
        $scores = array_filter($scores, function($item) use ($id) {
            return $item['id'] != $id;
        });
        $scores = array_values($scores);

        Session::put('scores', $scores);

        return redirect()->route('scores.index')->with('success', '删除成功！');
    }
}

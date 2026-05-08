<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>yxhu's 学生成绩表</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Microsoft YaHei', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        .header h1 {
            font-size: 28px;
            font-weight: bold;
        }
        .toolbar {
            padding: 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .search-box {
            display: flex;
            gap: 10px;
            flex: 1;
            max-width: 400px;
        }
        .search-box input {
            flex: 1;
            padding: 10px 15px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .search-box input:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        .btn-warning:hover {
            background: #ffca2c;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4);
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #e4606d;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            background: #f8f9fa;
        }
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
            color: #333;
        }
        tbody tr:hover {
            background: #f8f9fa;
        }
        .actions {
            display: flex;
            gap: 8px;
        }
        .pagination {
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
        .pagination a, .pagination span {
            padding: 8px 15px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            color: #495057;
            text-decoration: none;
            transition: all 0.3s;
        }
        .pagination a:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .pagination .active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .pagination .disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .info {
            text-align: center;
            padding: 15px;
            color: #6c757d;
            font-size: 14px;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .modal-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #dee2e6;
        }
        .modal-header h3 {
            color: #333;
            font-size: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #495057;
            font-weight: 600;
        }
        .form-group input {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 25px;
        }
        .alert {
            padding: 15px;
            margin: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        .empty-state .icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>yxhu's 学生成绩表</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="toolbar">
            <form class="search-box" method="GET" action="{{ route('scores.index') }}">
                <input type="text" name="search" placeholder="搜索姓名或成绩..." value="{{ $search }}">
                <button type="submit" class="btn btn-primary">搜索</button>
                @if($search)
                    <a href="{{ route('scores.index') }}" class="btn btn-primary" style="background: #6c757d;">清除</a>
                @endif
            </form>
            <button class="btn btn-primary" onclick="openAddModal()">+ 添加学生</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">序号</th>
                    <th>姓名</th>
                    <th>成绩</th>
                    <th style="width: 180px;">操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paginator->items as $index => $item)
                <tr>
                    <td>{{ ($paginator->currentPage - 1) * $paginator->perPage + $index + 1 }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['score'] }}</td>
                    <td>
                        <div class="actions">
                            <button class="btn btn-warning btn-sm" onclick="openEditModal({{ $item['id'] }}, {!! json_encode($item['name']) !!}, {{ $item['score'] }})">编辑</button>
                            <form action="{{ route('scores.destroy', $item['id']) }}" method="POST" style="display: inline;" onsubmit="return confirm('确定要删除吗？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">删除</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <div class="icon">📝</div>
                            <p>暂无数据</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($paginator->hasPages)
        <div class="pagination">
            @if($paginator->onFirstPage)
                <span class="disabled">上一页</span>
            @else
                <a href="{{ route('scores.index', ['page' => $paginator->currentPage - 1, 'search' => $search]) }}">上一页</a>
            @endif

            @for($i = 1; $i <= $paginator->lastPage; $i++)
                @if($i == $paginator->currentPage)
                    <span class="active">{{ $i }}</span>
                @else
                    <a href="{{ route('scores.index', ['page' => $i, 'search' => $search]) }}">{{ $i }}</a>
                @endif
            @endfor

            @if($paginator->hasMorePages)
                <a href="{{ route('scores.index', ['page' => $paginator->currentPage + 1, 'search' => $search]) }}">下一页</a>
            @else
                <span class="disabled">下一页</span>
            @endif
        </div>
        @endif

        <div class="info">
            共 {{ $paginator->total }} 条记录，当前第 {{ $paginator->currentPage }} 页
        </div>
    </div>

    <!-- 添加模态框 -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>添加学生成绩</h3>
            </div>
            <form action="{{ route('scores.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="add_name">姓名</label>
                    <input type="text" id="add_name" name="name" required placeholder="请输入姓名">
                </div>
                <div class="form-group">
                    <label for="add_score">成绩</label>
                    <input type="number" id="add_score" name="score" required min="0" max="100" placeholder="请输入成绩 (0-100)">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" onclick="closeAddModal()">取消</button>
                    <button type="submit" class="btn btn-primary">保存</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 编辑模态框 -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>编辑学生成绩</h3>
            </div>
            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id" name="id">
                <div class="form-group">
                    <label for="edit_name">姓名</label>
                    <input type="text" id="edit_name" name="name" required placeholder="请输入姓名">
                </div>
                <div class="form-group">
                    <label for="edit_score">成绩</label>
                    <input type="number" id="edit_score" name="score" required min="0" max="100" placeholder="请输入成绩 (0-100)">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" onclick="closeEditModal()">取消</button>
                    <button type="submit" class="btn btn-primary">更新</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // 添加模态框
        function openAddModal() {
            document.getElementById('addModal').classList.add('active');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.remove('active');
            document.getElementById('add_name').value = '';
            document.getElementById('add_score').value = '';
        }

        // 编辑模态框
        function openEditModal(id, name, score) {
            document.getElementById('editModal').classList.add('active');
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_score').value = score;
            document.getElementById('editForm').action = '{{ url('scores') }}/' + id;
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        // 点击模态框背景关闭
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });

        // ESC 键关闭模态框
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddModal();
                closeEditModal();
            }
        });
    </script>
</body>
</html>

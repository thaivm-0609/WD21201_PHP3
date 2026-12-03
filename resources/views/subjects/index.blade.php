<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Danh sách môn học</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên môn</th>
                <th>Mã môn</th>
                <th>Trạng thái</th>
                <th>Ngành học</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subjects as $s) 
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->code }}</td>
                <td>{{ $s->status == 1 ? 'Hoạt động' : 'Không hoạt động' }}</td>
                <td>{{ optional($s->major)->name }}</td>
                <td>
                    <a href="{{ route('subjects.edit', $s->id) }}">Chỉnh sửa</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
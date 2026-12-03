<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Form chỉnh sửa môn học</h1>
    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="">Tên môn học</label>
            <input type="text" name="name" value="{{ $subject->name }}">
            @error('name')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="">Mã môn học</label>
            <input type="text" name="code" value="{{ $subject->code }}">
            @error('code')
                <span style="color:red;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="">Trạng thái</label>
            <select name="status" id="">
                <option @selected($subject->status == 0) value="0">Không hoạt động</option>
                <option @selected($subject->status == 1) value="1">Hoạt động</option>
            </select>
        </div>
        <div>
            <label for="">Ngành học</label>
            <select name="major_id" id="">
                @foreach($majors as $m)
                    <option 
                        @selected($subject->major_id == $m['id']) 
                        value="{{ $m['id'] }}"
                    >   
                        {{ $m['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
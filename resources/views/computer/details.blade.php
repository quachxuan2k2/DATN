<div>
    <h1>Thông tin máy tính</h1>
    <p>Tên máy tính: {{ $computer->name }}</p>
    <p>Tên phòng máy: {{ $computer->room->name ?? 'Không có tên phòng' }}</p>
    <p>Trạng thái: {{ $computer->status->status ?? 'Không có trạng thái' }}</p>
    <p>Biến động: {{ $computer->change }}</p>
    <p>Người cập nhật: {{ $computer->username }}</p>
    <p>Ngày cập nhật: {{ $computer->created_at }}</p>
</div>
@endsection

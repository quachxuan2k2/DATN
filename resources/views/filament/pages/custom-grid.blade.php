<style>
    .hover-container {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .hover-info {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        background-color: rgba(46, 126, 245, 0.7);
        /* Màu nền xanh lá cây */
        color: white;
        padding: 1rem;
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
        z-index: 10;
        /* Đảm bảo phần thông tin nằm trên hình ảnh */
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        pointer-events: none;
        /* Ngăn chặn tương tác khi ẩn */
    }

    .hover-container:hover .hover-info {
        opacity: 1;
        /* Hiển thị thông tin khi hover */
    }

    .filter-green {
        filter: hue-rotate(20deg) saturate(1.5);
        /* Điều chỉnh nếu cần */
    }

    .filter-gray {
        filter: grayscale(100%) contrast(80%);
    }

    .action-buttons {
        position: relative;
        /* Thực hiện để các nút không bị ảnh hưởng bởi z-index của .hover-info */
        z-index: 5;
        /* Đặt dưới .hover-info */
        background-color: rgba(255, 255, 255, 0.7);
        /* Nền trắng với độ trong suốt */
    }
</style>

<div>
    @php
        // Lấy máy tính đầu tiên từ bảng
        $computer = $this->getTableQuery()->first();
        // Lấy thông tin phòng máy dựa trên room_id của máy tính
        $room = \App\Models\ComputerRoom::find($computer->room_id);
    @endphp
    <h2 class="text-3xl font-bold text-blue-500 text-center">
        {{ ucwords($room->name) }}
    </h2>
</div>

<div class="grid grid-cols-9 gap-4 p-5">
    @foreach ($this->getTableQuery()->get() as $index => $computer)
        @php
            $latestStatus = \App\Models\StatusComputer::where('computer_id', $computer->id)
                ->orderBy('created_at', 'desc')
                ->first();
        @endphp

        <!-- Nếu là cột giữa (phần hành lang chiếm 10%) -->
        @if ($index % 4 == 2)
            <div class="col-span-1"></div> <!-- Hành lang trống ở giữa (10% chiều ngang) -->
        @endif

        <div class="relative col-span-2 overflow-hidden hover-container {{ $latestStatus && $latestStatus->status == 'Hoạt động' ? 'filter-green' : 'filter-gray' }}">
            <img src="{{ Vite::asset('resources/media/maytinh.png') }}" alt="Hình ảnh máy tính" class="w-full h-[200px] transition-transform duration-300">
            <div class="hover-info w-full h-[200px] font-bold">
                <p style="font-size:13px; text-align: left;">Tên máy : {{ $computer->name }} </p>
                <p style="font-size:13px; text-align: left;">CPU: {{ $computer->cpu }} Mainboard: {{ $computer->main }}</p>
                <p style="font-size:13px; text-align: left;">Mainboard: {{ $computer->main }}</p>
                <p style="font-size:13px; text-align: left;">RAM: {{ $computer->ram }} </p>
                <p style="font-size:13px; text-align: left;">SSD: {{ $computer->ssd }}</p>
                <p style="font-size:13px; text-align: left;">VGA: {{ $computer->vga }}</p>
                <p style="font-size:13px; text-align: left;">Trạng thái: {{ $latestStatus ? $latestStatus->status : 'Không có trạng thái' }}</p>
            </div>
            <div class="action-buttons justify-center absolute bottom-0 flex space-x-2 p-4 bg-white bg-opacity-70">
                @if (Auth::check() && \App\Models\RolesPermission::where('role_id', Auth::user()->role_id)->where('permission_id', 5)->exists())
                    <a href="{{ route('computers.edit', $computer->id) }}" class="bg-blue-500 text-white border border-blue-600 px-4 py-2 rounded hover:bg-blue-600 hover:border-blue-700 transition duration-300">Sửa</a>
                @endif     
                @if (Auth::check() && \App\Models\RolesPermission::where('role_id', Auth::user()->role_id)->where('permission_id', 6)->exists())   
                    <form action="{{ route('computers.destroy', $computer->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white border border-red-600 px-4 py-2 rounded hover:bg-red-600 hover:border-red-700 transition duration-300">Xóa</button>
                    </form>
                @endif
            </div>
        </div>
    @endforeach
</div>

@extends('layouts.app')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/tailwindcss@2.x.x/dist/tailwind.min.css"></script>

    <div class="container-fluid page-header w-100" style="margin-bottom: 20px; padding: 0;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px;">
                <h3 class="display-4 text-white text-uppercase">Thư viện ảnh</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="/">Trang chủ</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Thư viện ảnh</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto p-4">
        <!-- Navbar -->
        <nav class="flex justify-center space-x-4 mb-8">
            <button onclick="showTab('active')" id="activeBtn" class="px-4 py-2 bg-blue-500 text-white rounded">Hoạt động</button>
            <button onclick="showTab('plan')" id="planBtn" class="px-4 py-2 bg-green-500 text-white rounded">Kế hoạch</button>
            <button onclick="showTab('news')" id="newsBtn" class="px-4 py-2 bg-purple-500 text-white rounded">Tin tức</button>
            <button onclick="showTab('admission')" id="admissionBtn" class="px-4 py-2 bg-yellow-500 text-white rounded">Tuyển sinh</button>
            <button onclick="showTab('alumni')" id="alumniBtn" class="px-4 py-2 bg-orange-500 text-white rounded">Cựu sinh viên</button>
        </nav>

        <!-- Thư viện ảnh -->
        <div id="activeTab" class="tab-content">
            @php
                $activeImages = \App\Models\Active::select('cover_path')->get();
            @endphp
            <div class="grid grid-cols-4 gap-4">
                @foreach ($activeImages as $image)
                    @if ($image->cover)
                        <img src="{{ $image->cover->getSignedUrl() }}" alt="Active Image" class="w-full h-auto">
                    @endif
                @endforeach
            </div>
        </div>

        <div id="planTab" class="tab-content hidden">
            @php
                $planImages = \App\Models\Plan::select('cover_path')->get();
            @endphp
            <div class="grid grid-cols-4 gap-4">
                @foreach ($planImages as $image)
                    @if ($image->cover)
                        <img src="{{ $image->cover->getSignedUrl() }}" alt="Plan Image" class="w-full h-auto">
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Tin tức Tab -->
        <div id="newsTab" class="tab-content hidden">
            @php
                $newsImages = \App\Models\Infomation::where('type', 'Tin tức')->select('cover_path')->get();
            @endphp
            <div class="grid grid-cols-4 gap-4">
                @foreach ($newsImages as $image)
                    @if ($image->cover)
                        <img src="{{ $image->cover->getSignedUrl() }}" alt="News Image" class="w-full h-auto">
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Tuyển sinh Tab -->
        <div id="admissionTab" class="tab-content hidden">
            @php
                $admissionImages = \App\Models\Infomation::where('type', 'Tuyển sinh')->select('cover_path')->get();
            @endphp
            <div class="grid grid-cols-4 gap-4">
                @foreach ($admissionImages as $image)
                    @if ($image->cover)
                        <img src="{{ $image->cover->getSignedUrl() }}" alt="Admission Image" class="w-full h-auto">
                    @endif
                @endforeach
            </div>
        </div>

        <!-- Cựu sinh viên Tab -->
        <div id="alumniTab" class="tab-content hidden">
            @php
                $alumniImages = \App\Models\Infomation::where('type', 'Cựu sinh viên')->select('cover_path')->get();
            @endphp
            <div class="grid grid-cols-4 gap-4">
                @foreach ($alumniImages as $image)
                    @if ($image->cover)
                        <img src="{{ $image->cover->getSignedUrl() }}" alt="Alumni Image" class="w-full h-auto">
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <script>
        function showTab(tab) {
            // Hide all tab content
            document.querySelectorAll('.tab-content').forEach(tabContent => {
                tabContent.classList.add('hidden');
            });

            // Remove active class from all buttons
            document.querySelectorAll('nav button').forEach(btn => {
                btn.classList.remove('bg-blue-700', 'bg-green-700', 'bg-purple-700', 'bg-yellow-700', 'bg-orange-700');
            });

            // Show the clicked tab content
            document.getElementById(tab + 'Tab').classList.remove('hidden');

            // Add active class to clicked button
            switch (tab) {
                case 'active':
                    document.getElementById('activeBtn').classList.add('bg-blue-700');
                    break;
                case 'plan':
                    document.getElementById('planBtn').classList.add('bg-green-700');
                    break;
                case 'news':
                    document.getElementById('newsBtn').classList.add('bg-purple-700');
                    break;
                case 'admission':
                    document.getElementById('admissionBtn').classList.add('bg-yellow-700');
                    break;
                case 'alumni':
                    document.getElementById('alumniBtn').classList.add('bg-orange-700');
                    break;
            }
        }

        // Initialize the first tab as active
        document.addEventListener('DOMContentLoaded', function() {
            showTab('active');
        });
    </script>
@endsection

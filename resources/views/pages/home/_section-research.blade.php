<div class="bg-slate-50">
    <div class="section">
        <div class="pb-20 pt-10">
            <h1 class="title-section text-center">Nghiên cứu đào tạo</h1>

            <div class="min-w-100 flex flex-wrap gap-8 pt-6">
                @foreach ($researchCenters as $center)
                    <x-card class="w-full min-w-full flex-1 text-center lg:min-w-[200px]">
                        <div class="flex flex-col sm:flex-row sm:h-64">
                            <img class="h-full sm:w-[200px] cursor-pointer object-cover"
                                src="{{ Vite::asset('resources/media/' . $center['cover']) }}" alt="center-image">
                            <div class="flex-1 p-4 text-left overflow-clip">
                                <h3 class="pb-2 text-base font-medium uppercase">{{ $center['title'] }}</h3>
                                <p class="" x-data="{ description: {{ json_encode($center['description']) }} }" x-html="description"></p>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </div>
    </div>
</div>

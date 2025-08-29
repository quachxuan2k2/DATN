<div class="bg-white">
    <div class="section">
        <div class="pb-20 pt-10">
            <div class="flex flex-wrap">
                {{-- Article --}}
                <div class="shadow-xs w-full rounded-md bg-slate-50 px-4 py-5 md:w-1/2">
                    <div class="flex justify-between pb-4">
                        <h3 class="border-l-4 border-primary-500 pl-2 text-xl text-sky-600 font-bold uppercase">Góc từ
                            thiện</h3>
                        <a href="/goc-tu-thien">
                            <x-link-btn class="text-base font-medium">
                                Xem thêm >
                            </x-link-btn>
                        </a>
                    </div>

                    <div class="flex flex-col gap-2">
                        @foreach ($charityArticles as $article)
                            <div class="h-[200px]">
                                <x-home.card-article :url="$article['slug']" :title="$article['title']" :description="$article['description']"
                                    :cover="$article->cover?->getSignedUrl()">
                                </x-home.card-article>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Article --}}
                <div class="shadow-xs w-full rounded-md bg-slate-50 px-4 py-5 md:w-1/2">
                    <div class="flex justify-between pb-4">
                        <h3 class="border-l-4 border-primary-500 pl-2 text-xl uppercase text-sky-600 font-bold">Y học
                            thưởng thức
                        </h3>
                        <a href="/y-hoc-thuong-thuc">
                            <x-link-btn class="text-base font-medium">
                                Xem thêm >
                            </x-link-btn>
                        </a>

                    </div>

                    <div class="flex flex-col gap-2">
                        @foreach ($medicalArticles as $article)
                            <div class="h-[200px]">
                                <x-home.card-article :url="$article['slug']" :title="$article['title']" :description="$article['description']"
                                    :cover="$article->cover?->getSignedUrl()">
                                </x-home.card-article>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

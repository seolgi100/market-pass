@if ($paginator->hasPages())
    <div class="flex items-center justify-between mt-6 px-4">
        <!-- 이전 버튼 -->
        <button 
            onclick="window.location='{{ $paginator->previousPageUrl() }}'"
            @if($paginator->onFirstPage()) disabled @endif
            class="flex items-center gap-2 px-4 py-2 rounded-lg border transition-colors
                   {{ $paginator->onFirstPage() 
                      ? 'border-gray-200 text-gray-400 cursor-not-allowed' 
                      : 'border-gray-300 text-gray-700 hover:bg-gray-50' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            <span class="font-medium">이전</span>
        </button>

        <!-- 페이지 정보 -->
        <div class="flex items-center gap-3">
            <span class="text-sm text-gray-600">
                <span class="font-bold text-orange-600">{{ $paginator->currentPage() }}</span>
                <span class="mx-1">/</span>
                <span class="font-medium">{{ $paginator->lastPage() }}</span>
            </span>
            
            <!-- 페이지 번호들 (모바일에서는 숨김) -->
            <div class="hidden sm:flex items-center gap-1">
                @foreach(range(1, $paginator->lastPage()) as $page)
                    @if($page == $paginator->currentPage())
                        <!-- 현재 페이지 -->
                        <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-orange-600 text-white font-bold text-sm">
                            {{ $page }}
                        </span>
                    @elseif($page == 1 || $page == $paginator->lastPage() || abs($page - $paginator->currentPage()) <= 1)
                        <!-- 첫 페이지, 마지막 페이지, 현재 페이지 근처 -->
                        <a href="{{ $paginator->url($page) }}" 
                           class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm transition-colors">
                            {{ $page }}
                        </a>
                    @elseif(($page == 2 && $paginator->currentPage() > 3) || ($page == $paginator->lastPage() - 1 && $paginator->currentPage() < $paginator->lastPage() - 2))
                        <!-- ... 표시 -->
                        <span class="w-8 h-8 flex items-center justify-center text-gray-400">...</span>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- 다음 버튼 -->
        <button 
            onclick="window.location='{{ $paginator->nextPageUrl() }}'"
            @if(!$paginator->hasMorePages()) disabled @endif
            class="flex items-center gap-2 px-4 py-2 rounded-lg border transition-colors
                   {{ !$paginator->hasMorePages() 
                      ? 'border-gray-200 text-gray-400 cursor-not-allowed' 
                      : 'border-gray-300 text-gray-700 hover:bg-gray-50' }}">
            <span class="font-medium">다음</span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
@endif
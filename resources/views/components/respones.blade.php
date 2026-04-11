<div class="fixed top-5 right-5 space-y-3 z-50">

    <!-- 🔥 ALPINE FLASH -->
    <template x-for="msg in $store.flash.messages" :key="msg.id">
        <div
            x-show="true"
            x-transition
            class="min-w-[260px] px-4 py-3 rounded shadow-lg text-white"
            :class="{
                'bg-green-500': msg.type === 'success',
                'bg-red-500': msg.type === 'error',
                'bg-yellow-500': msg.type === 'warning',
                'bg-blue-500': msg.type === 'info'
            }"
        >
            <div class="font-bold text-sm uppercase mb-1"
                 x-text="msg.type"></div>

            <div class="text-sm"
                 x-text="msg.message"></div>
        </div>
    </template>

    <!-- 🔵 LARAVEL FLASH (fallback reload) -->
    @foreach (['success','error','warning','info'] as $type)
        @if (session($type))
            <div class="min-w-[260px] px-4 py-3 rounded shadow-lg text-white
                {{ $type == 'success' ? 'bg-green-500' : '' }}
                {{ $type == 'error' ? 'bg-red-500' : '' }}
                {{ $type == 'warning' ? 'bg-yellow-500' : '' }}
                {{ $type == 'info' ? 'bg-blue-500' : '' }}">

                <div class="font-bold text-sm uppercase mb-1">
                    {{ strtoupper($type) }}
                </div>

                <div class="text-sm">
                    {{ session($type) }}
                </div>
            </div>
        @endif
    @endforeach

</div>
<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 py-6">
        <!-- BREADCRUMB -->
        {{-- <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
            <b><a href="{{ route('layups.show', $layers->supplier->id) }}">kembali</a></b> | 
            <a href="{{ route('suppliers.index') }}">Suppliers</a> /
            <a href="{{ route('layups.show', $layers->supplier->id) }}">{{ $layers->name }}</a> / <a>Layers</a>
        </div> --}}
        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4 flex items-center gap-2">

            <a href="{{ route('layups.show', $layers->supplier->id) }}" class="text-green-500 hover:underline font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>

            </a>

            <span>|</span>

            <a href="{{ route('suppliers.index') }}" class="hover:text-green-500 hover:underline">
                Suppliers
            </a>

            <span>/</span>

            <a href="{{ route('layups.show', $layers->supplier->id) }}" class="hover:text-green-500 hover:underline">
                {{ $layers->name }}
            </a>

            <span>/</span>

            <span class="text-gray-700 dark:text-gray-200 font-semibold">
                Layers
            </span>

        </div>
        <!-- HEADER CARD -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 flex items-center justify-between">

            <!-- LEFT SIDE -->
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                    Layup Specification: {{ $layers->name ?? 'Belum Memilih Layup' }}
                </h1>
            </div>

            <!-- RIGHT SIDE (STATS) -->
            <div class="flex items-center gap-6 text-sm text-gray-600 dark:text-gray-300">
                <div class="h-10 w-px bg-gray-300 dark:bg-gray-600"></div>
                <!-- Total Thickness -->
                <div class="text-right">
                    <div class="text-xs uppercase tracking-wide">Total Thickness</div>
                    <div class="text-lg text-center font-semibold text-gray-800 dark:text-gray-100">
                        {{ $layers->layers->sum('thickness') ?? 0 }}
                    </div>
                </div>

                <!-- Divider -->
                <div class="h-10 w-px bg-gray-300 dark:bg-gray-600"></div>

                <!-- Total Layers -->
                <div class="text-right">
                    <div class="text-xs uppercase tracking-wide">Total Layers</div>
                    <div class="text-lg text-center font-semibold text-gray-800 dark:text-gray-100">
                        {{ $layers->layers->count() ?? 0 }}
                    </div>
                </div>

            </div>

        </div>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg overflow-hidden">

                    <div class="p-6">

                        <!-- HEADER -->
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">
                                    Associated Layups
                                </h1>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Manage timber layup configurations.
                                </p>
                            </div>

                            <div class="flex gap-3">
                                <button @click="$store.modal.open('add_layers', {{ Js::from($layers) }})"
                                    class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    + Add Layup
                                </button>
                            </div>
                        </div>
                        {{-- @dd($layers) --}}
                        <!-- TABLE -->
                        <!-- TABLE -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">

                                <!-- HEADER -->
                                <thead class="text-xs uppercase text-gray-500 border-b dark:border-gray-700">
                                    <tr>
                                        <th>Layer Order</th>
                                        <th>Thickness</th>
                                        <th>Width</th>
                                        <th>Angle</th>
                                        <th>Created At</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>

                                <!-- BODY -->
                                <tbody class="divide-y dark:divide-gray-700">

                                    @forelse ($layers->layers as $layer)
                                        <tr x-data="{ open: false }">

                                            <!-- ORDER -->
                                            <td class="font-semibold">
                                                {{ $layer->layer_order }}
                                            </td>

                                            <!-- THICKNESS -->
                                            <td>
                                                {{ $layer->thickness }}
                                            </td>

                                            <!-- WIDTH -->
                                            <td>
                                                {{ $layer->width }}
                                            </td>

                                            <!-- ANGLE -->
                                            <td>
                                                {{ $layer->angle }}
                                            </td>

                                            <!-- CREATED -->
                                            <td>
                                                {{ $layer->created_at }}
                                            </td>

                                            <!-- ACTION -->
                                            <td class="text-right w-16" x-data="{
                                                open: false,
                                                top: 0,
                                                left: 0,
                                            
                                                toggle(event) {
                                                    this.open = !this.open
                                            
                                                    const rect = event.target.getBoundingClientRect()
                                            
                                                    this.top = rect.bottom + window.scrollY
                                                    this.left = rect.right - 176
                                                }
                                            }">

                                                <!-- BUTTON -->
                                                <button @click="toggle($event)"
                                                    class="p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    ⋯
                                                </button>

                                                <!-- DROPDOWN -->
                                                <template x-teleport="body">
                                                    <div x-show="open" @click.outside="open = false" x-transition
                                                        class="fixed z-50 w-44 bg-white dark:bg-gray-800 border dark:border-gray-700 rounded-xl shadow-lg"
                                                        :style="`top: ${top}px; left: ${left}px;`">

                                                        <!-- VIEW -->
                                                        {{-- <a href="#"
                                                            class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                                                            View
                                                        </a> --}}

                                                        <!-- EDIT -->
                                                        <button
                                                            @click="$store.modal.open('edit_layer', {{ Js::from($layer) }})"
                                                            class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                                                            Edit
                                                        </button>

                                                        <!-- DELETE -->
                                                        <button
                                                            @click="$store.modal.open('delete_layer', {{ Js::from($layer) }})"
                                                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                            Delete
                                                        </button>

                                                    </div>
                                                </template>

                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-6 text-gray-500">
                                                No Layers Found
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>


    <x-popup.modal name="add_layers" title="Insert Layers">
        <button @click="console.log($store.modal)">
            Click me
        </button>
        <form :action="`/layers/store`" method="POST">
            @csrf
            <!-- hidden layup_id (jika sudah ada layup parent) -->
            <input type="hidden" name="layup_id" x-model="$store.modal.data.id">
            <!-- LAYER FIELDS -->
            <div class="grid grid-cols-2 gap-4 mb-4">

                <!-- layer_order -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                        Layer Order
                    </label>
                    <input type="number" name="layer_order"
                        class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                               bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- thickness -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                        Thickness
                    </label>
                    <input type="number" step="0.01" name="thickness"
                        class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                               bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- width -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                        Width
                    </label>
                    <input type="number" step="0.01" name="width"
                        class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                               bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- angle -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                        Angle
                    </label>
                    <input type="number" step="0.01" name="angle"
                        class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                               bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

            </div>

            <!-- BUTTON -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full py-2 rounded-full text-white font-medium 
                           bg-green-600 hover:bg-green-700 
                           transition duration-200 shadow-md">
                    Save Layup + Layer
                </button>
            </div>
        </form>

    </x-popup.modal>

    <x-popup.modal name="edit_layer" title="Edit Layer">

        <form :action="`/layers/${$store.modal.data?.id}`" method="POST">
            @csrf
            @method('PUT')

            <!-- LAYER FIELDS -->
            <div class="grid grid-cols-2 gap-4 mb-4">

                <!-- layer_order -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                        Layer Order
                    </label>
                    <input type="number" name="layer_order" x-model="$store.modal.data.layer_order"
                        class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                               bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- thickness -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                        Thickness
                    </label>
                    <input type="number" step="0.01" name="thickness" x-model="$store.modal.data.thickness"
                        class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                               bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- width -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                        Width
                    </label>
                    <input type="number" step="0.01" name="width" x-model="$store.modal.data.width"
                        class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                               bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

                <!-- angle -->
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                        Angle
                    </label>
                    <input type="number" step="0.01" name="angle" x-model="$store.modal.data.angle"
                        class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                               bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>

            </div>

            <!-- BUTTON -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full py-2 rounded-full text-white font-medium 
                           bg-green-600 hover:bg-green-700 
                           transition duration-200 shadow-md">
                    Update Layer
                </button>
            </div>

        </form>

    </x-popup.modal>

    <x-popup.modal name="delete_layer" title="Delete Layer">

        <p>
            Are you sure delete Layer Order :
            <b x-text="$store.modal.data?.layer_order"></b> ?
        </p>

        <form :action="`/layers/${$store.modal.data?.id}`" method="POST">
            @csrf
            @method('DELETE')

            <div class="pt-2">
                <button type="submit"
                    class="w-full py-2 rounded-full text-white font-medium 
                           bg-red-600 hover:bg-red-700 
                           transition duration-200 shadow-md">
                    Delete
                </button>
            </div>
        </form>

    </x-popup.modal>

</x-app-layout>

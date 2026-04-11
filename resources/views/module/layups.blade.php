<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 py-6">

        <!-- BREADCRUMB -->
        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4 flex items-center gap-2">

            <!-- Back Button -->
            <a href="{{ route('suppliers.index') }}" class="text-green-500 hover:text-green-600 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>

            <span>/</span>

            <!-- Breadcrumb -->
            <a href="{{ route('suppliers.index') }}" class="hover:text-green-500 hover:underline">
                Suppliers
            </a>

            <span>/</span>

            <span class="text-gray-700 dark:text-gray-200 font-medium">
                {{ $supplier->name ?? '-' }}
            </span>

        </div>
        <!-- HEADER CARD -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 flex items-center justify-between">

            <!-- LEFT SIDE -->
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                        {{ $supplier->name ?? ' Belum Memilih Supplayers ' }}
                    </h1>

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
                                <button type="button"
                                    @click="$store.modal.open('import_file', {{ Js::from($supplier) }})"
                                    class="px-4 py-2 text-sm border rounded-lg">
                                    Import
                                </button>
                                <a href='/layups/excel/{{ $supplier->id }}'
                                    class="px-4 py-2 text-sm border rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                                    Excel
                                </a>
                                <button @click="$store.modal.open('add_layups', {{ Js::from($supplier) }})"
                                    class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700">
                                    + Add Layup
                                </button>
                            </div>
                        </div>

                        <!-- TABLE -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">

                                <!-- HEADER -->
                                <thead class="text-xs uppercase text-gray-500 border-b dark:border-gray-700">
                                    <tr>
                                        <th>Name</th>
                                        <th>created_at</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>

                                <!-- BODY -->
                                <tbody class="divide-y dark:divide-gray-700">

                                    @forelse ($supplier->layups as $layup)
                                        <tr x-data="{ open: false }" class="relative">
                                            <td class="font-semibold">
                                                {{ $layup->name }}
                                            </td>

                                            <td>
                                                {{ $layup->created_at }}
                                            </td>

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

                                                <!-- DROPDOWN (PORTAL / BODY) -->
                                                <template x-teleport="body">
                                                    <div x-show="open" @click.outside="open = false" x-transition
                                                        class="fixed z-50 w-44 bg-white dark:bg-gray-800 
                   border dark:border-gray-700 rounded-xl shadow-lg"
                                                        :style="`top: ${top}px; left: ${left}px;`">
                                                        <!-- VIEW -->
                                                        <a href="{{ route('layers.show', $layup->id) }}"
                                                            class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                                                            Layers
                                                        </a>

                                                        <!-- EDIT -->
                                                        <a @click="$store.modal.open('edit_layup', {{ Js::from($layup) }})"
                                                            class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                                                            Edit
                                                        </a>

                                                        <!-- DELETE -->
                                                        <button
                                                            @click="$store.modal.open('delete_layup', {{ Js::from($layup) }})"
                                                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                            Delete
                                                        </button>
                                                    </div>
                                                </template>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-6 text-gray-500">
                                                No Layups Found
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>

                        <!-- FOOTER -->
                        {{-- <div class="flex items-center justify-between mt-4 text-sm text-gray-500">

                            <div>
                                Showing {{ $layups->firstItem() }}
                                to {{ $layups->lastItem() }}
                                of {{ $layups->total() }} layups
                            </div>

                            <div class="flex gap-2">
                                @if ($layups->onFirstPage())
                                    <button class="px-3 py-1 border rounded opacity-50">‹</button>
                                @else
                                    <a href="{{ $layups->previousPageUrl() }}"
                                        class="px-3 py-1 border rounded hover:bg-gray-100">
                                        ‹
                                    </a>
                                @endif

                                @if ($layups->hasMorePages())
                                    <a href="{{ $layups->nextPageUrl() }}"
                                        class="px-3 py-1 border rounded hover:bg-gray-100">
                                        ›
                                    </a>
                                @else
                                    <button class="px-3 py-1 border rounded opacity-50">›</button>
                                @endif
                            </div>

                        </div> --}}

                    </div>
                </div>
            </div>
        </div>

    </div>


    <x-popup.modal name="add_layups" title="Insert Layups">

        <form :action="`/layups/store`" method="POST">
            @csrf

            <!-- hidden supplier_id -->
            <input type="hidden" name="supplier_id" x-model="$store.modal.data.id">

            <!-- NAME -->
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                    Layup Name
                </label>

                <input type="text" name="name" placeholder="Enter layup name"
                    class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                           bg-white dark:bg-gray-700 
                           text-gray-800 dark:text-gray-100 
                           placeholder-gray-400 dark:placeholder-gray-400
                           focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <!-- BUTTON -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full py-2 rounded-full text-white font-medium 
                           bg-green-600 hover:bg-green-700 
                           transition duration-200 shadow-md">
                    Save Layup
                </button>
            </div>
        </form>

    </x-popup.modal>

    <x-popup.modal name="import_file" title="Import File" width="max-w-4xl">

        <!-- IMPORTANT: x-data HARUS DI SINI -->
        <div class="p-4 space-y-5 max-h-[70vh] overflow-y-auto" x-data="importHandler()" x-init="init()">

            <!-- FILE INPUT -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                    Upload File
                </label>

                <input type="file" @change="handleFile($event)"
                    class="mt-2 block w-full border rounded-lg p-2 dark:bg-gray-700 dark:border-gray-600">
            </div>
            <!-- ANALYZE BUTTON -->
            <div class="flex gap-3">

                <!-- ANALYZE -->
                <div class="flex-1">
                    <button type="button" @click="analyzeFile($store.modal.data.id)"
                        class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        <span x-show="!analyzing">Analyze File</span>
                        <span x-show="analyzing">Analyzing...</span>
                    </button>

                    <p class="text-xs text-gray-500 mt-2">
                        Check conflicts before importing data
                    </p>
                </div>

                <!-- CLEAR -->
                <div class="flex-1 flex flex-col justify-end">
                    <button type="button" @click="clearAnalysis()"
                        class="w-full px-4 py-2 mb-6 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                        Clear
                    </button>
                </div>

            </div>

            <!-- ANALYSIS RESULT -->
            <div x-show="analysisResult" class="bg-gray-100 dark:bg-gray-800 p-3 rounded-lg text-sm">

                <p class="font-semibold mb-3">Analysis Result:</p>

                <div class="flex gap-4">

                    <!-- SIDEBAR -->
                    <div class="w-1/3 space-y-2">

                        <template x-for="(item, key) in analysisResult?.data || {}" :key="key">
                            <button @click="selectLayup(key)" :disabled="item.status_button === 'disabled'"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-lg transition text-sm"
                                :class="[
                                    selectedKey === key ?
                                    'bg-indigo-600 text-white' :
                                    'bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200',
                                    item.status_button === 'disabled' ?
                                    'opacity-50 cursor-not-allowed' :
                                    'hover:bg-gray-100 dark:hover:bg-gray-600'
                                ]">

                                <!-- LEFT SIDE -->
                                <div class="flex items-center gap-2 truncate">

                                    <!-- NAMA -->
                                    <span class="font-medium truncate" x-text="item.layup"></span>

                                    <!-- KETERANGAN -->
                                    <template x-if="item.status_button === 'disabled' && item.ket">
                                        <span class="text-xs text-gray-300 bg-gray-500 px-2 py-0.5 rounded">
                                            <span x-text="item.ket"></span>
                                        </span>
                                    </template>

                                </div>

                                <!-- RIGHT SIDE (ICON) -->
                                <div class="flex items-center">

                                    <!-- ✅ SUCCESS -->
                                    <template x-if="item.status_button === 'disabled'">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-green-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </template>

                                    <!-- ⚠️ CONFLICT -->
                                    <template
                                        x-if="item.status_button !== 'disabled' && item.analysis?.some(r => r.status === 'conflict')">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-red-500">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                        </svg>
                                    </template>

                                </div>

                            </button>
                        </template>

                    </div>

                    <!-- TABLE -->
                    <div class="w-2/3">

                        <!-- TITLE -->
                        <p class="font-semibold mb-2 flex items-center gap-3">

                            <!-- NAMA -->
                            <span x-text="currentLayup?.layup"></span>

                            <!-- SELECT -->
                            <select x-model="actionType" :disabled="currentLayup?.status_save === 'done'"
                                class="border rounded px-2 py-1 text-sm dark:bg-gray-700 dark:border-gray-600">
                                <option value="overwrite">Overwrite Existing</option>
                                <option value="skip">Skip Conflict</option>
                                {{-- <option value="duplicate">Duplicate Layup</option>
                                <option value="reject">Reject Entire Import</option> --}}
                            </select>

                            <!-- BUTTON -->
                            <button class="px-3 py-1 text-xs rounded text-white"
                                :disabled="currentLayup?.status_save === 'done'"
                                :class="{
                                    'bg-red-600 hover:bg-red-700': actionType === 'overwrite',
                                    'bg-yellow-500 hover:bg-yellow-600': actionType === 'skip',
                                    'bg-blue-600 hover:bg-blue-700': actionType === 'duplicate',
                                    'bg-gray-700 hover:bg-gray-800': actionType === 'reject',
                                    'opacity-50 cursor-not-allowed': currentLayup?.status_save === 'done'
                                }"
                                @click="submitAction()" x-text="getActionLabel()"></button>

                            <template x-if="currentLayup?.ket">
                                <button class="px-3 py-1 text-xs rounded text-white bg-gray-700 hover:bg-gray-800"
                                    :disabled="currentLayup?.status_save === 'done'"
                                    :class="{
                                        'opacity-50 cursor-not-allowed': currentLayup?.status_save === 'done'
                                    }"
                                    @click="submitActionSimapan(currentLayup)">
                                    Save Data
                                </button>
                            </template>

                        </p>

                        <div class="flex gap-4">

                            <!-- ================= TABLE (DATABASE) ================= -->
                            <div class="w-1/2 bg-white dark:bg-gray-700 p-3 rounded">
                                <p class="font-semibold mb-2">Table</p>

                                <table class="w-full text-xs border border-gray-300">
                                    <thead class="bg-gray-100 dark:bg-gray-600 text-center">
                                        <tr>
                                            <th class="px-2 py-1">Layer</th>
                                            <th class="px-2 py-1">Thickness</th>
                                            <th class="px-2 py-1">Width</th>
                                            <th class="px-2 py-1">Angle</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <template x-for="(row, i) in currentLayup?.data?.table || []"
                                            :key="i">
                                            <tr class="border-t text-center">
                                                <td class="px-2 py-1" x-text="row.layer_order"></td>
                                                <td class="px-2 py-1" x-text="row.thickness"></td>
                                                <td class="px-2 py-1" x-text="row.width"></td>
                                                <td class="px-2 py-1" x-text="row.angle"></td>
                                            </tr>
                                        </template>

                                        <template x-if="(currentLayup?.data?.table || []).length === 0">
                                            <tr>
                                                <td colspan="4" class="text-center text-gray-400 py-2">
                                                    No table data
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                            <!-- ================= FILE ================= -->
                            <div class="w-1/2 bg-white dark:bg-gray-700 p-3 rounded">
                                <p class="font-semibold mb-2">File</p>

                                <table class="w-full text-xs border border-gray-300">
                                    <thead class="bg-gray-100 dark:bg-gray-600 text-center">
                                        <tr>
                                            <th class="px-2 py-1">Layer</th>
                                            <th class="px-2 py-1">Thickness</th>
                                            <th class="px-2 py-1">Width</th>
                                            <th class="px-2 py-1">Angle</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <template x-for="(row, i) in currentLayup?.data?.file || []"
                                            :key="i">
                                            <tr class="border-t text-center">
                                                <td class="px-2 py-1" x-text="row.layer_order"></td>
                                                <td class="px-2 py-1" x-text="row.thickness"></td>
                                                <td class="px-2 py-1" x-text="row.width"></td>
                                                <td class="px-2 py-1" x-text="row.angle"></td>
                                            </tr>
                                        </template>

                                        <template x-if="(currentLayup?.data?.file || []).length === 0">
                                            <tr>
                                                <td colspan="4" class="text-center text-gray-400 py-2">
                                                    No file data
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                        </div>

                        <!-- ================= ANALYSIS DETAIL ================= -->
                        <div class="mt-4">
                            <p class="font-semibold mb-2">Comparison</p>

                            <table class="w-full text-xs border border-gray-300">
                                <thead class="bg-gray-100 dark:bg-gray-600 text-center">
                                    <tr>
                                        <th class="px-2 py-1">Table</th>
                                        <th class="px-2 py-1">File</th>
                                        <th class="px-2 py-1">Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <template x-for="(row, i) in currentLayup?.analysis || []" :key="i">
                                        <tr :class="row.status === 'conflict' ? 'bg-red-100' : ''" class="align-top">

                                            <!-- TABLE -->
                                            <td class="px-2 py-1 text-left">
                                                <template x-if="row.table">
                                                    <div class="space-y-1">
                                                        <div>Layer: <span class="font-medium"
                                                                x-text="row.table.layer_order"></span></div>
                                                        <div>Thickness: <span x-text="row.table.thickness"></span>
                                                        </div>
                                                        <div>Width: <span x-text="row.table.width"></span></div>
                                                        <div>Angle: <span x-text="row.table.angle"></span></div>
                                                    </div>
                                                </template>
                                                <template x-if="!row.table">
                                                    <span class="text-gray-400">-</span>
                                                </template>
                                            </td>

                                            <!-- FILE -->
                                            <td class="px-2 py-1 text-left">
                                                <template x-if="row.file">
                                                    <div class="space-y-1">
                                                        <div>Layer: <span class="font-medium"
                                                                x-text="row.file.layer_order"></span></div>
                                                        <div>Thickness: <span x-text="row.file.thickness"></span></div>
                                                        <div>Width: <span x-text="row.file.width"></span></div>
                                                        <div>Angle: <span x-text="row.file.angle"></span></div>
                                                    </div>
                                                </template>
                                                <template x-if="!row.file">
                                                    <span class="text-gray-400">-</span>
                                                </template>
                                            </td>

                                            <!-- STATUS -->
                                            <td class="px-2 py-1 text-center align-middle">
                                                <span class="px-2 py-1 rounded text-xs"
                                                    :class="row.status === 'conflict' ?
                                                        'bg-red-500 text-white' :
                                                        'bg-yellow-500 text-white'"
                                                    x-text="row.status"></span>
                                            </td>

                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>

            </div>

            <!-- IMPORT BUTTON -->
            {{-- <div class="flex justify-end gap-3 pt-4 border-t dark:border-gray-700">

                <button type="button" @click="$store.modal.close()"
                    class="px-4 py-2 rounded-lg border hover:bg-gray-100 dark:hover:bg-gray-700">
                    Cancel
                </button>

                <button type="button" @click="uploadFile"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">

                    <span x-show="!loading">Confirm Import</span>
                    <span x-show="loading">Importing...</span>

                </button>

            </div> --}}

        </div>

    </x-popup.modal>

    <x-popup.modal name="edit_layup" title="Edit Layups">

        <form :action="`/layups/${$store.modal.data?.id}`" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                    Name
                </label>
                <input type="text" name="name" x-model="$store.modal.data.name"
                    placeholder="Enter supplier name"
                    class="w-full px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 
                           bg-white dark:bg-gray-700 
                           text-gray-800 dark:text-gray-100 
                           placeholder-gray-400 dark:placeholder-gray-400
                           focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <!-- BUTTON -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full py-2 rounded-full text-white font-medium 
                           bg-green-600 hover:bg-green-700 
                           transition duration-200 shadow-md">
                    Update Supplier
                </button>
            </div>
        </form>

    </x-popup.modal>

    <x-popup.modal name="delete_layup" title="Delete Layups">

        <p>
            Are you sure delete
            <b x-text="$store.modal.data?.name"></b> ?
        </p>

        <form :action="`/layups/${$store.modal.data?.id}`" method="POST">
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

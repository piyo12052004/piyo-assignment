<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">

        <div>
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">
                Suppliers
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage timber suppliers and material sourcing.
            </p>
        </div>

        <div>

            <!-- BUTTON -->
            <a @click="$store.modal.open('add-supplier')"
                class="inline-flex items-center px-4 py-2 text-white text-sm font-medium rounded-lg shadow cursor-pointer"
                style="background-color: #3F7A5C;">
                + Add Supplier
            </a>

            <!-- MODAL -->
            <x-popup.modal name="add-supplier" title="Add Supplier">

                <x-slot name="title">
                    Add Supplier
                </x-slot>

                <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4">
                    @csrf
                    <!-- NAME -->
                    <div>
                        <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">
                            Name
                        </label>
                        <input type="text" name="name" placeholder="Enter supplier name"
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
                            Save Supplier
                        </button>
                    </div>
                </form>

            </x-popup.modal>

        </div>

    </div>

    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <!-- LEFT: SEARCH -->
        <form method="GET" class="w-full max-w-sm relative mb-4">

            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                <!-- Search Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-4.35-4.35M16.65 10.5a6.15 6.15 0 1 1-12.3 0 6.15 6.15 0 0 1 12.3 0Z" />
                </svg>
            </span>

            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search suppliers by name..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                       bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-200 
                       focus:outline-none focus:ring-2 focus:ring-green-600">
        </form>


        <!-- RIGHT: ACTION BUTTONS -->
        <div class="flex items-center gap-3">

            <!-- Filter -->
            {{-- <button
                class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-gray-600 
                       text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">

                <!-- Filter Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 4.5h18M6.75 9h10.5M10.5 13.5h3M11.25 18h1.5" />
                </svg>

                Filter
            </button> --}}

            <!-- Export -->
            <span  x-data="exportAllSuppliers()">

                <button @click="exportData"
                    class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-gray-600 
                       text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">

                    <!-- Export Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>

                    Export
                </button>
            </span>

            {{-- <button 
                class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-gray-600 
                   text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">

                <!-- Export Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>

            </button> --}}

        </div>

    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- TABLE -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">

                            <!-- HEADER -->
                            <thead class="text-gray-500 uppercase text-xs border-b dark:border-gray-700">
                                <tr>
                                    <th class="py-3">Name</th>
                                    {{-- <th>Total Layups</th> --}}
                                    <th>Created At</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>

                            <!-- BODY -->
                            <tbody class="divide-y dark:divide-gray-700">

                                @forelse ($suppliers as $supplier)
                                    <tr x-data="{ open: false }" class="relative">

                                        <!-- NAME -->
                                        <td class="py-4 flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-semibold">
                                                {{ strtoupper(substr($supplier->name, 0, 2)) }}
                                            </div>

                                            <div class="font-semibold">
                                                {{ $supplier->name }}
                                            </div>
                                        </td>

                                        <!-- DATE -->
                                        <td>
                                            {{ $supplier->created_at->format('d M Y') }}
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
                                                    <a href="{{ route('layups.show', $supplier->id) }}"
                                                        class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                                                        Layups
                                                    </a>

                                                    <!-- EDIT -->
                                                    <button
                                                        @click="$store.modal.open('edit_supplier', {{ Js::from($supplier) }})"
                                                        class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                                                        Edit
                                                    </button>
                                                    <span x-data="exportSupplier({{ $supplier->id }})">
                                                        <button @click="exportData"
                                                            class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-green-600 hover:bg-red-50">
                                                            Export Suplayers
                                                        </button>
                                                    </span>

                                                    <!-- DELETE -->
                                                    <button
                                                        @click="$store.modal.open('delete_supplier', {{ Js::from($supplier) }})"
                                                        class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                        Delete
                                                    </button>
                                                </div>
                                            </template>
                                        </td>

                                        <!-- ACTION -->
                                        {{-- <td class="text-right relative w-16">

                                            <!-- BUTTON -->
                                            <button @click="open = !open"
                                                class="p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                                                ⋯
                                            </button>

                                            <!-- DROPDOWN -->
                                            <div x-show="open" x-transition @click.outside="open = false"
                                                class="absolute right-0 mt-2 w-44 bg-white dark:bg-gray-800 
                                                   border border-gray-200 dark:border-gray-700 
                                                   rounded-xl shadow-lg z-50 overflow-hidden">

                                                <!-- VIEW -->
                                                <a href="{{ route('layups.show', $supplier->id) }}"
                                                    class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    Layups
                                                </a>

                                                <!-- EDIT -->
                                                <button
                                                    @click="$store.modal.open('edit_supplier', {{ Js::from($supplier) }})"
                                                    class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    Edit
                                                </button>

                                                <!-- DELETE -->
                                                <button
                                                    @click="$store.modal.open('delete_supplier', {{ Js::from($supplier) }})"
                                                    class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                    Delete
                                                </button>

                                            </div>

                                        </td> --}}

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-6">
                                            No Data Found
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    <!-- FOOTER -->
                    <div class="flex items-center justify-between mt-4 text-sm text-gray-500">

                        <!-- INFO DATA -->
                        <div>
                            Showing {{ $suppliers->firstItem() }}
                            to {{ $suppliers->lastItem() }}
                            of {{ $suppliers->total() }} results
                        </div>

                        <!-- PAGINATION -->
                        <div class="flex gap-2">

                            @if ($suppliers->onFirstPage())
                                <button class="px-3 py-1 border rounded-md opacity-50 cursor-not-allowed">‹</button>
                            @else
                                <a href="{{ $suppliers->previousPageUrl() }}"
                                    class="px-3 py-1 border rounded-md hover:bg-gray-100 dark:hover:bg-gray-700">
                                    ‹
                                </a>
                            @endif

                            @if ($suppliers->hasMorePages())
                                <a href="{{ $suppliers->nextPageUrl() }}"
                                    class="px-3 py-1 border rounded-md hover:bg-gray-100 dark:hover:bg-gray-700">
                                    ›
                                </a>
                            @else
                                <button class="px-3 py-1 border rounded-md opacity-50 cursor-not-allowed">›</button>
                            @endif

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <x-popup.modal name="edit_supplier" title="Edit Supplier">

        <form :action="`/suppliers/${$store.modal.data?.id}`" method="POST">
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

    <x-popup.modal name="delete_supplier" title="Delete Supplier">

        <p>
            Are you sure delete
            <b x-text="$store.modal.data?.name"></b> ?
        </p>

        <form :action="`/suppliers/${$store.modal.data?.id}`" method="POST">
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

<x-layouts.app :title="__('Product Items')">

    <div class="space-y-8">

        @if(session('success'))
            <div class="rounded-xl bg-pink-100 p-4 text-pink-800 border border-pink-300 dark:bg-pink-900/30 dark:text-pink-200 dark:border-pink-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <div class="flex items-center justify-between rounded-xl bg-white p-6 shadow-lg border border-pink-100 dark:bg-neutral-800 dark:border-pink-900">
                <div>
                    <p class="text-sm font-medium text-pink-600 dark:text-pink-400">Total Products</p>
                    <h2 class="mt-1 text-4xl font-extrabold text-neutral-900 dark:text-white">
                        {{ $products->count() }}
                    </h2>
                </div>
                <div class="w-14 h-14 rounded-full flex items-center justify-center bg-gradient-to-br from-pink-500 to-violet-500 text-white shadow-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l3-8H6.4M7 13L5.6 6M7 13l-2 8h14l-2-8M10 21a1 1 0 100-2 1 1 0 000 2zm6 0a1 1 0 100-2 1 1 0 000 2z"/>
                    </svg>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-xl bg-white p-6 shadow-lg border border-violet-100 dark:bg-neutral-800 dark:border-violet-900">
                <div>
                    <p class="text-sm font-medium text-violet-600 dark:text-violet-400">Top Brand</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-neutral-900 dark:text-white">
                        BLK Cosmetic
                    </h2>
                </div>
                <div class="w-14 h-14 rounded-full flex items-center justify-center bg-gradient-to-br from-violet-500 to-pink-500 text-white shadow-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2.25l2.54 5.15 5.68.83-4.11 4.01.97 5.66L12 16.9 6.92 18.9l.97-5.66L3.78 9.23l5.68-.83L12 2.25z"/>
                    </svg>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-xl bg-white p-6 shadow-lg border border-pink-100 dark:bg-neutral-800 dark:border-pink-900">
                <div>
                    <p class="text-sm font-medium text-pink-600 dark:text-pink-400">Total Categories</p>
                    <h2 class="mt-1 text-4xl font-extrabold text-neutral-900 dark:text-white">
                        {{ $categories->count() }}
                    </h2>
                </div>
                <div class="w-14 h-14 rounded-full flex items-center justify-center bg-gradient-to-br from-pink-500 to-violet-500 text-white shadow-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </div>
            </div>

        </div>

        <div class="rounded-xl border border-pink-300 bg-pink-50 p-6 shadow-md dark:border-pink-800 dark:bg-pink-900/20">
            <button onclick="document.getElementById('addFormContent').classList.toggle('hidden')"
                    class="w-full text-left flex justify-between items-center focus:outline-none">
                <h2 class="text-xl font-semibold text-neutral-900 dark:text-white">
                    Add New Cosmetic
                </h2>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-700 dark:text-pink-300" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
            </button>

            <div id="addFormContent" class="hidden mt-6">
                <form action="{{ route('products.store') }}" method="POST" class="grid gap-6 md:grid-cols-2">
                    @csrf

                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Cosmetic Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                     focus:border-pink-500 focus:ring-2 focus:ring-pink-500/30
                                     dark:border-pink-700 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <div>
                        <label for="price" class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Price</label>
                        <input type="number" id="price" name="price" step="0.01" value="{{ old('price') }}" required
                               class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                     focus:border-pink-500 focus:ring-2 focus:ring-pink-500/30
                                     dark:border-pink-700 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <div class="md:col-span-2">
                        <label for="category_id" class="mb-1 block text-sm font-medium text-violet-700 dark:text-violet-300">Category</label>
                        <select id="category_id" name="category_id" required
                                class="w-full rounded-lg border border-violet-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                     focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30
                                     dark:border-violet-700 dark:bg-neutral-800 dark:text-white">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @if(old('category_id') == $cat->id) selected @endif>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Description</label>
                        <textarea id="description" name="description" rows="2"
                                  class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                     focus:border-pink-500 focus:ring-2 focus:ring-pink-500/30
                                     dark:border-pink-700 dark:bg-neutral-800 dark:text-white">{{ old('description') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="rounded-xl bg-pink-600 px-6 py-2.5 text-sm font-medium text-white shadow-md hover:bg-pink-700 transition duration-150">
                            Add Cosmetic
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <div class="space-y-4">
            <h2 class="text-2xl font-semibold text-neutral-900 dark:text-white border-l-4 border-violet-500 pl-3">Product Catalog</h2>

            @if($products->isEmpty())
                <div class="rounded-xl border border-violet-300 bg-white p-8 shadow-sm dark:border-violet-800 dark:bg-neutral-900 text-center">
                    <p class="text-lg text-violet-500 dark:text-violet-300">No cosmetic items found. Start by adding one above!</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($products as $item)
                        <div class="rounded-xl border border-violet-200 bg-white p-5 shadow-lg dark:border-violet-800 dark:bg-neutral-900 transition hover:shadow-xl">
                            <div class="flex items-center justify-between border-b border-pink-100 pb-3 mb-3 dark:border-pink-900">
                                <h3 class="text-lg font-bold text-pink-600 dark:text-pink-400 truncate">{{ $item->name }}</h3>
                                <span class="bg-violet-100 text-violet-800 text-xs font-semibold px-3 py-1 rounded-full dark:bg-violet-900 dark:text-violet-300">
                                    {{ $item->category->name ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                <p class="text-2xl font-extrabold text-violet-700 dark:text-violet-300">
                                    ${{ number_format($item->price, 2) }}
                                </p>
                                <p class="text-sm text-neutral-500 dark:text-neutral-400 h-10 overflow-hidden">
                                    {{ Str::limit($item->description, 80) }}
                                </p>
                            </div>

                            <div class="mt-4 flex justify-end space-x-3 pt-3 border-t border-violet-100 dark:border-violet-900">
                                <button onclick="editCosmetic({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ $item->category_id }}', '{{ $item->price }}', '{{ addslashes($item->description) }}')"
                                        class="text-sm font-medium text-violet-600 hover:text-violet-800 dark:text-violet-300 dark:hover:text-violet-400 transition">
                                    Edit
                                </button>
                                <form action="{{ route('products.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete {{ addslashes($item->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-sm font-medium text-pink-600 hover:text-pink-800 dark:text-pink-300 dark:hover:text-pink-400 transition">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    <div id="editModal" class="fixed inset-0 hidden z-[9999] items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="w-full max-w-2xl rounded-xl border border-pink-300 bg-white p-6 shadow-2xl dark:border-pink-700 dark:bg-neutral-900">

            <h2 class="mb-6 text-2xl font-bold text-neutral-900 dark:text-white border-b pb-3 border-pink-100 dark:border-pink-800">Edit Cosmetic</h2>

            <form id="editForm" method="POST">
                @csrf @method('PUT')

                <div class="grid gap-6 md:grid-cols-2">

                    <div>
                        <label class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Name</label>
                        <input id="edit_name" name="name" required
                               class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                      focus:border-pink-500 focus:ring-2 focus:ring-pink-500/30 dark:border-pink-600 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Price</label>
                        <input id="edit_price" name="price" type="number" step="0.01" required
                               class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                      focus:border-pink-500 focus:ring-2 focus:ring-pink-500/30 dark:border-pink-600 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-violet-700 dark:text-violet-300">Category</label>
                        <select id="edit_category" name="category_id" required
                                class="w-full rounded-lg border border-violet-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                     focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 dark:border-violet-600 dark:bg-neutral-800 dark:text-white">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Description</label>
                        <textarea id="edit_description" rows="3" name="description"
                                  class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                     focus:border-pink-500 focus:ring-2 focus:ring-pink-500/30 dark:border-pink-600 dark:bg-neutral-800 dark:text-white"></textarea>
                    </div>

                </div>

                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-pink-100 dark:border-pink-800">
                    <button type="button" onclick="closeEditModal()"
                            class="rounded-xl border border-neutral-300 px-5 py-2.5 text-sm text-neutral-700 shadow-sm hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700 transition duration-150">
                        Cancel
                    </button>

                    <button type="submit" class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-medium text-white shadow-md hover:bg-violet-700 transition duration-150">
                        Update Cosmetic
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function editCosmetic(id, name, category_id, price, description) {
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');

            document.getElementById('editForm').action = `/products/${id}`;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_category').value = category_id;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_description').value = description || '';
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }
    </script>

</x-layouts.app>
<x-layouts.app :title="__('Categories')">
    <div class="space-y-8">

        @if(session('success'))
            <div class="rounded-xl bg-green-100 p-4 text-green-800 border border-green-300 dark:bg-green-900/30 dark:text-green-200 dark:border-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-xl border border-pink-300 bg-white shadow-xl dark:border-pink-800 dark:bg-neutral-900">
            <div class="border-b border-pink-200 dark:border-pink-800 px-6 pt-4">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    {{-- 1. ADD NEW CATEGORY TAB (Now first) --}}
                    <button type="button" 
                            id="tab-add-button"
                            onclick="showTab('add')" 
                            class="tab-button inline-flex items-center border-b-2 border-transparent py-3 px-1 text-sm font-medium text-neutral-500 hover:border-pink-300 hover:text-pink-600 dark:text-neutral-400 dark:hover:border-pink-700 dark:hover:text-pink-300">
                        ✨ Add New Category
                    </button>
                    
                    {{-- 2. CATEGORY LIST TAB (Now second) --}}
                    <button type="button" 
                            id="tab-list-button"
                            onclick="showTab('list')" 
                            class="tab-button inline-flex items-center border-b-2 border-transparent py-3 px-1 text-sm font-medium text-neutral-500 hover:border-pink-300 hover:text-pink-600 dark:text-neutral-400 dark:hover:border-pink-700 dark:hover:text-pink-300"
                            aria-current="page">
                        📜 Category List ({{ $categories->count() }})
                    </button>
                </nav>
            </div>

            <div id="tab-add-content" class="p-6">
                <div class="rounded-xl bg-pink-50 p-6 dark:bg-pink-900/20">
                    <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid gap-6 md:grid-cols-2">
                            <div class="md:col-span-1">
                                <label for="name" class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Category Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                    placeholder="e.g., Lipsticks, Eyeliners" required
                                    class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                          focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30
                                          dark:border-pink-700 dark:bg-neutral-800 dark:text-white">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="description" class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Description</label>
                                <textarea id="description" name="description" rows="2" placeholder="Brief description of products in this category"
                                      class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                             focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30
                                             dark:border-pink-700 dark:bg-neutral-800 dark:text-white">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="rounded-xl bg-violet-600 px-6 py-2.5 text-sm font-medium text-white shadow-md transition-colors hover:bg-violet-700 focus:ring-2 focus:ring-violet-500/30">
                                Save Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="tab-list-content" class="hidden p-6">
                <div class="overflow-x-auto rounded-xl border border-violet-200 dark:border-violet-700">
                    <table class="w-full min-w-full">
                        <thead>
                            <tr class="border-b border-violet-300 bg-violet-50 dark:border-violet-700 dark:bg-neutral-800/50">
                                <th class="px-4 py-3 text-sm font-bold text-violet-700 text-center dark:text-violet-300">#</th>
                                <th class="px-4 py-3 text-sm font-bold text-violet-700 text-left dark:text-violet-300">Category Name</th>
                                <th class="px-4 py-3 text-sm font-bold text-violet-700 text-left dark:text-violet-300 hidden sm:table-cell">Description</th>
                                <th class="px-4 py-3 text-sm font-bold text-violet-700 text-center dark:text-violet-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-pink-100 dark:divide-neutral-700">
                            @forelse($categories as $category)
                                <tr class="transition-colors hover:bg-pink-50 dark:hover:bg-neutral-800/50" id="category-row-{{ $category->id }}">
                                    <td class="px-4 py-3 text-center text-sm text-neutral-600 dark:text-neutral-400 w-16">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 text-left text-sm font-medium text-neutral-900 dark:text-white">
                                        <span class="category-name-display">{{ $category->name }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-left text-sm text-neutral-600 dark:text-neutral-400 hidden sm:table-cell">
                                        <span class="category-description-display">{{ Str::limit($category->description, 50) ?? 'N/A' }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm whitespace-nowrap w-40">
                                        <button type="button" onclick="editCategory(
                                                {{ $category->id }},
                                                '{{ addslashes($category->name) }}',
                                                '{{ addslashes($category->description) }}')"
                                            class="text-violet-600 font-medium transition-colors hover:text-violet-800 dark:text-violet-400 dark:hover:text-violet-300">
                                            Edit
                                        </button>
                                        <span class="mx-2 text-neutral-300 dark:text-neutral-600">|</span>
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete the category: {{ addslashes($category->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-btn text-pink-600 font-medium transition-colors hover:text-pink-700 dark:text-pink-400 dark:hover:text-pink-300">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-base text-pink-500 dark:text-pink-300">
                                        No categories found. Use the "Add New Category" tab to create one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <div id="editCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="w-full max-w-xl rounded-xl border border-violet-300 bg-white p-6 shadow-2xl dark:border-violet-800 dark:bg-neutral-900">
            <h2 class="mb-6 text-2xl font-bold text-violet-700 dark:text-violet-300 border-b pb-3 border-pink-100 dark:border-pink-800">Edit Category</h2>

            <form id="editCategoryForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Category Name</label>
                        <input type="text" id="edit_category_name" name="name" required
                               class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                     focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 dark:border-pink-700 dark:bg-neutral-800 dark:text-white">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-pink-700 dark:text-pink-300">Description</label>
                        <textarea id="edit_description" name="description" rows="3"
                                  class="w-full rounded-lg border border-pink-300 bg-white px-4 py-2.5 text-sm shadow-sm
                                     focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 dark:border-pink-700 dark:bg-neutral-800 dark:text-white"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-pink-100 dark:border-pink-800">
                    <button type="button" onclick="closeEditModal()"
                            class="rounded-xl border border-neutral-300 px-5 py-2.5 text-sm font-medium text-neutral-700 shadow-sm hover:bg-neutral-100 dark:border-neutral-600 dark:text-neutral-300 dark:hover:bg-neutral-700 transition duration-150">
                        Cancel
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-medium text-white shadow-md transition-colors hover:bg-violet-700">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // --- Tab Functionality ---
        document.addEventListener('DOMContentLoaded', () => {
            // Ensure the ADD tab is visible and active by default
            showTab('add'); 
        });

        function showTab(tabName) {
            const tabs = {
                'add': { button: document.getElementById('tab-add-button'), content: document.getElementById('tab-add-content') },
                'list': { button: document.getElementById('tab-list-button'), content: document.getElementById('tab-list-content') }
            };

            for (const key in tabs) {
                const tab = tabs[key];
                const isActive = key === tabName;

                if (isActive) {
                    tab.content.classList.remove('hidden');
                    tab.button.classList.add('text-violet-600', 'border-violet-600', 'dark:text-violet-400', 'dark:border-violet-400');
                    tab.button.classList.remove('text-neutral-500', 'border-transparent', 'hover:border-pink-300', 'hover:text-pink-600', 'dark:text-neutral-400', 'dark:hover:border-pink-700', 'dark:hover:text-pink-300');
                    tab.button.setAttribute('aria-current', 'page');
                } else {
                    tab.content.classList.add('hidden');
                    tab.button.classList.remove('text-violet-600', 'border-violet-600', 'dark:text-violet-400', 'dark:border-violet-400');
                    tab.button.classList.add('text-neutral-500', 'border-transparent', 'hover:border-pink-300', 'hover:text-pink-600', 'dark:text-neutral-400', 'dark:hover:border-pink-700', 'dark:hover:text-pink-300');
                    tab.button.removeAttribute('aria-current');
                }
            }
        }

        // --- Modal Functionality ---
        function editCategory(id, name, description) {
            document.getElementById('editCategoryModal').classList.remove('hidden');
            document.getElementById('editCategoryModal').classList.add('flex');
            // Assuming your route is '/categories/{category}'
            document.getElementById('editCategoryForm').action = "/categories/" + id;

            document.getElementById('edit_category_name').value = name;
            document.getElementById('edit_description').value = description || '';
        }

        function closeEditModal() {
            document.getElementById('editCategoryModal').classList.add('hidden');
            document.getElementById('editCategoryModal').classList.remove('flex');

            document.getElementById('editCategoryForm').reset();
        }
    </script>
</x-layouts.app>
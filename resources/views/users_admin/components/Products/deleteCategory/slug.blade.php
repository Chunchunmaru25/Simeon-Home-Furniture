<!-- Slugs Table Card -->
<div class="h-64 overflow-y-auto border border-gray-300 bg-white rounded shadow">
    <div class="p-2 bg-gray-100 font-bold sticky top-0 flex items-center justify-between">
        <span>Slugs</span>

        <!-- Add Slug Button -->
        <button type="button" class="hover:scale-110 transition" id="addSlug">
            <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M11 8C11 7.44772 11.4477 7 12 7C12.5523 7 13 7.44772 13 8V11H16C16.5523 11 17 11.4477 17 12C17 12.5523 16.5523 13 16 13H13V16C13 16.5523 12.5523 17 12 17C11.4477 17 11 16.5523 11 16V13H8C7.44771 13 7 12.5523 7 12C7 11.4477 7.44772 11 8 11H11V8Z"
                        fill="#0F0F0F"></path>
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M23 12C23 18.0751 18.0751 23 12 23C5.92487 23 1 18.0751 1 12C1 5.92487 5.92487 1 12 1C18.0751 1 23 5.92487 23 12ZM3.00683 12C3.00683 16.9668 7.03321 20.9932 12 20.9932C16.9668 20.9932 20.9932 16.9668 20.9932 12C20.9932 7.03321 16.9668 3.00683 12 3.00683C7.03321 3.00683 3.00683 7.03321 3.00683 12Z"
                        fill="#0F0F0F"></path>
                </g>
            </svg>
        </button>

        <script>
            document.getElementById('addSlug').addEventListener('click', function(e) {
                document.getElementById('saveAddSlug').classList.remove('hidden');
            });
        </script>

        <!-- Add Slug Modal -->
        <x-modal id="saveAddSlug" title="Add New Slug" action="{{ route('a.addNewSlug') }}" primaryBtn="Submit"
            secondaryBtn="Cancel">

            @php
                $slugs = App\Models\Category\Section\Products_Slug::all();
            @endphp

            <div class="flex flex-col gap-2 max-h-80 overflow-y-auto">
                @foreach ($slugs as $slug)
                    <label class="flex items-center gap-3 p-2 rounded hover:bg-gray-100 cursor-pointer">

                        <input type="hidden" name="product_id" value="{{ $product_id }}">

                        <input type="checkbox" name="slugs[]" value="{{ $slug->id }}"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500">

                        <span class="flex-1 text-gray-800">{{ $slug->name }}</span>

                    </label>
                @endforeach
            </div>
        </x-modal>
    </div>

    <!-- Pivot Slugs Table -->
    @foreach ($Pivotslugs as $PivotSlug)
        @php
            $Slug = App\Models\Category\Section\Products_Slug::where('id', $PivotSlug->slugs_code)->first();
            $PivotSlugCount = $Pivotslugs->count();
        @endphp

        <div class="p-2 flex items-center justify-between border-b">
            <span>{{ $Slug->name }}</span>

            @if ($PivotSlugCount > 1)
                <div class="item_Btn">
                    <button type="button" data-id="{{ $PivotSlug->id }}" data-name="{{ $Slug->name }}"
                        class="p-1 rounded hover:bg-gray-200 transition itemSlug">
                        <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M10 12V17" stroke="#000000" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M14 12V17" stroke="#000000" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M4 7H20" stroke="#000000" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10"
                                    stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                                <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z"
                                    stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </g>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    @endforeach
</div>

<!-- JS for pivot slug modal -->
<script>
    document.querySelectorAll('.itemSlug').forEach(btn => {
        btn.addEventListener('click', function() {
            const pivotId = this.dataset.id;
            const slugName = this.dataset.name;

            document.getElementById('slugID').value = pivotId;
            document.getElementById('slugName').value = slugName;
            document.getElementById('PivotSlug').innerHTML = slugName;
            document.getElementById('SLUGID').innerHTML = pivotId;

            document.getElementById('deleteSlug').classList.remove('hidden');
        });
    });
</script>

<!-- Delete Slug Modal -->
<x-modal id="deleteSlug" title="Delete Slug" action="{{ route('a.DeleteSlug') }}" primaryBtn="Submit"
    secondaryBtn="Cancel">
    <input type="hidden" name="name" id="slugName">
    <input type="hidden" name="id" id="slugID">

    <p>
        Are you sure to delete pivot slug: <span id="SLUGID"></span>
        <strong id="PivotSlug"></strong>?
    </p>
</x-modal>

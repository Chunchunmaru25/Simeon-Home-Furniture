<style>
    .filter-radio,
    .filter-checkbox {
        display: none;
    }

    .filter-label {
        cursor: pointer;
    }

    .filter-radio:checked+span,
    .filter-checkbox:checked+span {
        border-color: #717fe0;
    }

    .filter-checkbox:checked+.tag-box {
        border-color: #717fe0;
    }
</style>
<form action="{{ route('shop.index') }}" method="GET">

    <div class="dis-none panel-search">
        <div class="search-wrapper">
            <button>
                <i class="zmdi zmdi-search"></i>
            </button>
            <input type="text" name="search" placeholder="Search" value="{{ request('search') }}">
        </div>
    </div>

    <div class="dis-none panel-filter w-full p-t-10">
        <div class="wrap-filter flex-w bg6 w-full p-lr-40 p-t-27 p-lr-15-sm">

            <div class="filter-col1 p-r-15 p-b-27">
                <div class="mtext-102 cl2 p-b-15">
                    Sort By
                </div>

                <ul>
                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-radio" type="radio" name="sort" value="default">

                            <span class="filter-link stext-106 trans-04">
                                Default
                            </span>
                        </label>
                    </li>

                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-radio" type="radio" name="sort" value="popularity">

                            <span class="filter-link stext-106 trans-04">
                                Popularity
                            </span>
                        </label>
                    </li>

                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-radio" type="radio" name="sort" value="augmentedreality">

                            <span class="filter-link stext-106 trans-04">
                                Augmented Reality
                            </span>
                        </label>
                    </li>
                </ul>
            </div>

            <div class="filter-col2 p-r-15 p-b-27">
                <div class="mtext-102 cl2 p-b-15">
                    Price
                </div>

                <ul>
                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-radio" type="radio" name="price" value="all">

                            <span class="filter-link stext-106 trans-04">
                                All
                            </span>
                        </label>
                    </li>

                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-radio" type="radio" name="price" value="0-1000">

                            <span class="filter-link stext-106 trans-04">
                                ₱0.00 - ₱1,000.00
                            </span>
                        </label>
                    </li>

                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-radio" type="radio" name="price" value="1000-5000">

                            <span class="filter-link stext-106 trans-04">
                                ₱1,000.00 - ₱5,000.00
                            </span>
                        </label>
                    </li>

                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-radio" type="radio" name="price" value="5000-10000">

                            <span class="filter-link stext-106 trans-04">
                                ₱5,000.00 - ₱10,000.00
                            </span>
                        </label>
                    </li>

                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-radio" type="radio" name="price" value="0-1000">

                            <span class="filter-link stext-106 trans-04">
                                ₱10,000.00 - ₱15,000.00
                            </span>
                        </label>
                    </li>

                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-radio" type="radio" name="price" value="0-1000">

                            <span class="filter-link stext-106 trans-04">
                                ₱15,000.00 - ₱20,000.00
                            </span>
                        </label>
                    </li>
                </ul>
            </div>

            <!-- Color (Multiple Select) -->
            <div class="filter-col3 p-r-15 p-b-27">
                <div class="mtext-102 cl2 p-b-15">
                    Color
                </div>

                <ul>
                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-checkbox" type="checkbox" name="color[]" value="black">

                            <span class="filter-link stext-106 trans-04">
                                <span class="fs-15 lh-12 m-r-6" style="color:#222;">
                                    <i class="zmdi zmdi-circle"></i>
                                </span>
                                Black
                            </span>
                        </label>
                    </li>

                    <li class="p-b-6">
                        <label class="filter-label">
                            <input class="filter-checkbox" type="checkbox" name="color[]" value="black">

                            <span class="filter-link stext-106 trans-04">
                                <span class="fs-15 lh-12 m-r-6" style="color:#ffffff;">
                                    <i class="zmdi zmdi-circle"></i>
                                </span>
                                white
                            </span>
                        </label>
                    </li>
                </ul>
            </div>
            <div class="filter-col4 p-b-27">
                <div class="mtext-102 cl2 p-b-15">
                    Tags
                </div>

                <div class="flex-w p-t-4 m-r--5">

                    <label>
                        <input class="filter-checkbox" type="checkbox" name="tags[]" value="sofa">

                        <span
                            class="flex-c-m stext-107 cl6 size-301 bor7 p-lr-15 hov-tag1 trans-04 m-r-5 m-b-5 tag-box">
                            Sofa
                        </span>
                    </label>

                    <label>
                        <input class="filter-checkbox" type="checkbox" name="tags[]" value="table">

                        <span
                            class="flex-c-m stext-107 cl6 size-301 bor7 p-lr-15 hov-tag1 trans-04 m-r-5 m-b-5 tag-box">
                            Table
                        </span>
                    </label>

                    <label>
                        <input class="filter-checkbox" type="checkbox" name="tags[]" value="chair">

                        <span
                            class="flex-c-m stext-107 cl6 size-301 bor7 p-lr-15 hov-tag1 trans-04 m-r-5 m-b-5 tag-box">
                            Chair
                        </span>
                    </label>

                    <label>
                        <input class="filter-checkbox" type="checkbox" name="tags[]" value="modern">

                        <span
                            class="flex-c-m stext-107 cl6 size-301 bor7 p-lr-15 hov-tag1 trans-04 m-r-5 m-b-5 tag-box">
                            Modern
                        </span>
                    </label>

                    <label>
                        <input class="filter-checkbox" type="checkbox" name="tags[]" value="aesthetic">

                        <span
                            class="flex-c-m stext-107 cl6 size-301 bor7 p-lr-15 hov-tag1 trans-04 m-r-5 m-b-5 tag-box">
                            Aesthetic
                        </span>
                    </label>
                </div>
            </div>

            <div class="w-full p-t-10">
                <button type="submit" class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04">
                    Apply Filter
                </button>
            </div>

        </div>
    </div>

</form>

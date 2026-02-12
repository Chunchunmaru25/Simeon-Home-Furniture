<link href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/boxicons.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/5.3.45/css/materialdesignicons.css"
    rel="stylesheet">

<div class="bg-gray-100 min-h-screen p-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h5 class="text-lg font-semibold">
            Order List
            <span class="text-gray-400 font-normal">(834)</span>
        </h5>

        <div class="flex flex-wrap items-center justify-end gap-3">

            <!-- View Toggle -->
            <div class="flex rounded-lg border bg-white">
                <button class="px-3 py-2 text-blue-600 bg-blue-50 rounded-l-lg">
                    <i class="bx bx-list-ul"></i>
                </button>
                <button class="px-3 py-2 text-gray-500 hover:bg-gray-50 rounded-r-lg">
                    <i class="bx bx-grid-alt"></i>
                </button>
            </div>

            <!-- Add Button -->
            <button
                class="flex items-center gap-1 bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700">
                <i class="bx bx-plus"></i> Add New
            </button>

            <!-- More -->
            <button class="text-gray-500 text-xl px-2">
                <i class="bx bx-dots-horizontal-rounded"></i>
            </button>

        </div>
    </div>

    <!-- Table -->

    <table class="w-full border-separate border-spacing-y-3">
        <thead>
            <tr class="text-left text-sm font-semibold text-gray-600">
                <th class="px-4 py-3 w-12">
                    <input type="checkbox" class="w-4 h-4">
                </th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Position</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Projects</th>
                <th class="px-4 py-3 w-48">Action</th>
            </tr>
        </thead>

        <tbody class="text-sm text-gray-700">

            <!-- Row -->
            <tr class="bg-white">
                <td class="px-4 py-3">
                    <input type="checkbox" class="w-4 h-4">
                </td>

                <td class="px-4 py-3 flex items-center gap-2 whitespace-nowrap">
                    <img src="https://bootdey.com/img/Content/avatar/avatar1.png" class="w-8 h-8 rounded-full">
                    <a href="#" class="hover:text-blue-600">Simon Ryles</a>
                </td>

                <td class="px-4 py-3 whitespace-nowrap">
                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-600">
                        Full Stack Developer
                    </span>
                </td>

                <td class="px-4 py-3 whitespace-nowrap">
                    SimonRyles@minible.com
                </td>

                <td class="px-4 py-3">125</td>

                <td class="px-4 py-3">
                    <button class="text-gray-500 hover:text-gray-700">
                        <i class="bx bx-dots-vertical-rounded"></i>
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

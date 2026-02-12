<!-- Font Awesome for icons -->
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">


<div class="px-4 py-2 bg-gray-100 border-b rounded-t-lg flex justify-between items-center">
    <strong class="text-lg font-semibold">Order history</strong>
    <div class="relative">
        <button type="button"
            class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1 rounded text-sm flex items-center">
            Filter history <i class="fa fa-filter ml-1"></i>
        </button>
        <!-- Dropdown menu (simplified, add JS for toggle if needed) -->
        <ul class="absolute right-0 mt-1 w-48 bg-white border border-gray-300 rounded shadow-lg hidden">
            <li><a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Approved
                    orders</a></li>
            <li><a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Pending
                    orders</a></li>
        </ul>
    </div>
</div>

<div class="p-4 space-y-4">
    <!-- Order 1 -->
    <div class="flex flex-wrap">
        <div class="w-full md:w-1/12 flex justify-center md:justify-start">
            <img src="https://bootdey.com/img/Content/user_3.jpg"
                class="w-12 h-12 rounded border-2 border-gray-300 object-cover" />
        </div>
        <div class="w-full md:w-11/12 mt-2 md:mt-0">
            <div class="flex justify-between items-start">
                <div>
                    <span class="font-semibold">Order name</span> <span
                        class="bg-blue-500 text-white px-2 py-1 rounded text-xs">group name</span><br />
                    Quantity: 2, cost: $323.13 <br />
                    <div class="mt-2 space-x-1">
                        <a href="#"
                            class="bg-green-500 hover:bg-green-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="View"><i class="fa fa-check"></i></a>
                        <a href="#"
                            class="bg-red-500 hover:bg-red-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="Danger"><i class="fa fa-trash"></i></a>
                        <a href="#"
                            class="bg-blue-500 hover:bg-blue-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="Danger"><i class="fa fa-usd"></i></a>
                    </div>
                </div>
                <label class="bg-red-500 text-white px-2 py-1 rounded text-xs">rejected</label>
            </div>
            <div class="mt-2 text-sm text-gray-600">order made on: 05/31/2014 by <a href="#"
                    class="text-blue-500">Jane Doe</a></div>
        </div>
    </div>

    <!-- Order 2 -->
    <div class="flex flex-wrap">
        <div class="w-full md:w-1/12 flex justify-center md:justify-start">
            <img src="https://bootdey.com/img/Content/user_1.jpg"
                class="w-12 h-12 rounded border-2 border-gray-300 object-cover" />
        </div>
        <div class="w-full md:w-11/12 mt-2 md:mt-0">
            <div class="flex justify-between items-start">
                <div>
                    <span class="font-semibold">Order name</span> <span
                        class="bg-blue-500 text-white px-2 py-1 rounded text-xs">group name</span><br />
                    Quantity: 12, cost: $12623.13<br />
                    <div class="mt-2 space-x-1">
                        <a href="#"
                            class="bg-green-500 hover:bg-green-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="View"><i class="fa fa-check"></i></a>
                        <a href="#"
                            class="bg-red-500 hover:bg-red-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="Danger"><i class="fa fa-trash"></i></a>
                        <a href="#"
                            class="bg-blue-500 hover:bg-blue-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="Danger"><i class="fa fa-usd"></i></a>
                    </div>
                </div>
                <label class="bg-blue-500 text-white px-2 py-1 rounded text-xs">pending</label>
            </div>
            <div class="mt-2 text-sm text-gray-600">order made on: 06/12/2014 by <a href="#"
                    class="text-blue-500">Jane Doe</a></div>
        </div>
    </div>

    <!-- Order 3 -->
    <div class="flex flex-wrap">
        <div class="w-full md:w-1/12 flex justify-center md:justify-start">
            <img src="https://bootdey.com/img/Content/user_3.jpg"
                class="w-12 h-12 rounded border-2 border-gray-300 object-cover" />
        </div>
        <div class="w-full md:w-11/12 mt-2 md:mt-0">
            <div class="flex justify-between items-start">
                <div>
                    <span class="font-semibold">Order name</span> <span
                        class="bg-blue-500 text-white px-2 py-1 rounded text-xs">group name</span><br />
                    Quantity: 4, cost: $523.13<br />
                    <div class="mt-2 space-x-1">
                        <a href="#"
                            class="bg-green-500 hover:bg-green-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="View"><i class="fa fa-check"></i></a>
                        <a href="#"
                            class="bg-red-500 hover:bg-red-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="Danger"><i class="fa fa-trash"></i></a>
                        <a href="#"
                            class="bg-blue-500 hover:bg-blue-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="Danger"><i class="fa fa-usd"></i></a>
                    </div>
                </div>
                <label class="bg-green-500 text-white px-2 py-1 rounded text-xs">Approved</label>
            </div>
            <div class="mt-2 text-sm text-gray-600">order made on: 06/20/2014 by <a href="#"
                    class="text-blue-500">Jane Doe</a></div>
        </div>
    </div>

    <!-- Order 4 -->
    <div class="flex flex-wrap">
        <div class="w-full md:w-1/12 flex justify-center md:justify-start">
            <img src="https://bootdey.com/img/Content/user_2.jpg"
                class="w-12 h-12 rounded border-2 border-gray-300 object-cover" />
        </div>
        <div class="w-full md:w-11/12 mt-2 md:mt-0">
            <div class="flex justify-between items-start">
                <div>
                    <span class="font-semibold">Order name</span> <span
                        class="bg-blue-500 text-white px-2 py-1 rounded text-xs">group name</span><br />
                    Quantity: 4, cost: $523.13<br />
                    <div class="mt-2 space-x-1">
                        <a href="#"
                            class="bg-green-500 hover:bg-green-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="View"><i class="fa fa-check"></i></a>
                        <a href="#"
                            class="bg-red-500 hover:bg-red-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="Danger"><i class="fa fa-trash"></i></a>
                        <a href="#"
                            class="bg-blue-500 hover:bg-blue-700 text-white px-2 py-1 rounded text-xs inline-flex items-center"
                            title="Danger"><i class="fa fa-usd"></i></a>
                    </div>
                </div>
                <label class="bg-blue-500 text-white px-2 py-1 rounded text-xs">pending</label>
            </div>
            <div class="mt-2 text-sm text-gray-600">order made on: 06/20/2014 by <a href="#"
                    class="text-blue-500">Jane Doe</a></div>
        </div>
    </div>
</div>

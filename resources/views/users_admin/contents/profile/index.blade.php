<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
<div class="mx-auto px-4 py-8">
    <div class="flex flex-wrap">
        <div class="w-full">
            <form class="space-y-6">
                <!-- Profile Information Panel -->
                <div class="bg-white shadow-md rounded-lg">
                    <div class="p-6">
                        <div class="flex flex-wrap">
                            <div class="w-full md:w-1/3 text-center">
                                <img alt=""
                                    class="w-48 h-48 rounded-full border-2 border-gray-300 mx-auto object-cover"
                                    title="" src="https://bootdey.com/img/Content/avatar/avatar7.png"
                                    data-original-title="Usuario">
                                {{-- <ul class="flex justify-center space-x-1 mt-4">
                                    <li><a href="#" class="text-yellow-400 hover:text-yellow-500"><i
                                                class="fas fa-star"></i></a></li>
                                    <li><a href="#" class="text-yellow-400 hover:text-yellow-500"><i
                                                class="fas fa-star"></i></a></li>
                                    <li><a href="#" class="text-yellow-400 hover:text-yellow-500"><i
                                                class="fas fa-star"></i></a></li>
                                    <li><a href="#" class="text-yellow-400 hover:text-yellow-500"><i
                                                class="fas fa-star"></i></a></li>
                                    <li><a href="#" class="text-yellow-400 hover:text-yellow-500"><i
                                                class="fas fa-star"></i></a></li>
                                </ul> --}}
                            </div>
                            <div class="w-full md:w-2/3">
                                <strong class="text-lg font-semibold">Information</strong><br>
                                <div class="overflow-x-auto mt-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- Left Table -->
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <tbody class="divide-y divide-gray-200">
                                                <tr>
                                                    <td class="px-4 py-2">
                                                        <strong class="text-blue-600">
                                                            <i class="fas fa-asterisk mr-2"></i>
                                                            Identificacion
                                                        </strong>
                                                    </td>
                                                    <td class="px-4 py-2 text-blue-600">
                                                        123456789
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-2">
                                                        <strong class="text-blue-600">
                                                            <i class="fas fa-user mr-2"></i>
                                                            Name
                                                        </strong>
                                                    </td>
                                                    <td class="px-4 py-2 text-blue-600">
                                                        Bootdey
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-2">
                                                        <strong class="text-blue-600">
                                                            <i class="fas fa-cloud mr-2"></i>
                                                            Lastname
                                                        </strong>
                                                    </td>
                                                    <td class="px-4 py-2 text-blue-600">
                                                        Bootstrap
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-2">
                                                        <strong class="text-blue-600">
                                                            <i class="fas fa-bookmark mr-2"></i>
                                                            Username
                                                        </strong>
                                                    </td>
                                                    <td class="px-4 py-2 text-blue-600">
                                                        bootnipets
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <!-- Right Table -->
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <tbody class="divide-y divide-gray-200">
                                                <tr>
                                                    <td class="px-4 py-2">
                                                        <strong class="text-blue-600">
                                                            <i class="fas fa-eye mr-2"></i>
                                                            Role
                                                        </strong>
                                                    </td>
                                                    <td class="px-4 py-2 text-blue-600">
                                                        Admin
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-2">
                                                        <strong class="text-blue-600">
                                                            <i class="fas fa-envelope mr-2"></i>
                                                            Email
                                                        </strong>
                                                    </td>
                                                    <td class="px-4 py-2 text-blue-600">
                                                        noreply@email.com
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-2">
                                                        <strong class="text-blue-600">
                                                            <i class="fas fa-calendar mr-2"></i>
                                                            Created
                                                        </strong>
                                                    </td>
                                                    <td class="px-4 py-2 text-blue-600">
                                                        20 jul 20014
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="px-4 py-2">
                                                        <strong class="text-blue-600">
                                                            <i class="fas fa-calendar mr-2"></i>
                                                            Modified
                                                        </strong>
                                                    </td>
                                                    <td class="px-4 py-2 text-blue-600">
                                                        20 jul 20014 20:00:00
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Info Panel -->
                <div class="bg-white shadow-md rounded-lg">
                    <div class="px-4 py-2 bg-gray-100 border-b rounded-t-lg">
                        <h4 class="text-lg font-semibold">User info</h4>
                    </div>
                    <div class="p-4 space-y-4">
                        <div class="md:flex md:items-center">
                            <label class="md:w-1/3 block text-sm font-medium text-gray-700">Location</label>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option selected="">Select country</option>
                                    <option>Belgium</option>
                                    <option>Canada</option>
                                    <option>Denmark</option>
                                    <option>Estonia</option>
                                    <option>France</option>
                                </select>
                            </div>
                        </div>
                        <div class="md:flex md:items-center">
                            <label class="md:w-1/3 block text-sm font-medium text-gray-700">Company name</label>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <input type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="md:flex md:items-center">
                            <label class="md:w-1/3 block text-sm font-medium text-gray-700">Position</label>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <input type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Info Panel -->
                <div class="bg-white shadow-md rounded-lg">
                    <div class="px-4 py-2 bg-gray-100 border-b rounded-t-lg">
                        <h4 class="text-lg font-semibold">Contact info</h4>
                    </div>
                    <div class="p-4 space-y-4">
                        <div class="md:flex md:items-center">
                            <label class="md:w-1/3 block text-sm font-medium text-gray-700">Work number</label>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <input type="tel"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="md:flex md:items-center">
                            <label class="md:w-1/3 block text-sm font-medium text-gray-700">Mobile number</label>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <input type="tel"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="md:flex md:items-center">
                            <label class="md:w-1/3 block text-sm font-medium text-gray-700">E-mail address</label>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <input type="email"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="md:flex md:items-center">
                            <label class="md:w-1/3 block text-sm font-medium text-gray-700">Work address</label>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <textarea rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Security Panel -->
                <div class="bg-white shadow-md rounded-lg">
                    <div class="px-4 py-2 bg-gray-100 border-b rounded-t-lg">
                        <h4 class="text-lg font-semibold">Security</h4>
                    </div>
                    <div class="p-4 space-y-4">
                        <div class="md:flex md:items-center">
                            <label class="md:w-1/3 block text-sm font-medium text-gray-700">Current password</label>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <input type="password"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="md:flex md:items-center">
                            <label class="md:w-1/3 block text-sm font-medium text-gray-700">New password</label>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <input type="password"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="md:flex md:items-start">
                            <div class="md:w-1/3"></div>
                            <div class="md:w-2/3 mt-1 md:mt-0">
                                <div class="flex items-center">
                                    <input type="checkbox" id="checkbox_1"
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                    <label for="checkbox_1" class="ml-2 block text-sm text-gray-900">Make this account
                                        public</label>
                                </div>
                            </div>
                        </div>
                        <div class="md:flex md:items-center">
                            <div class="md:w-1/3"></div>
                            <div class="md:w-2/3 mt-1 md:mt-0 space-x-2">
                                <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Submit</button>
                                <button type="reset"
                                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

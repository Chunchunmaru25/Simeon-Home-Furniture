<div class="bg-white rounded-xl shadow p-4">

    <div class="space-y-4">

        @foreach ($customers as $customer)
            <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition">

                <!-- Top Section -->
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">

                    <!-- Left Info -->
                    <div>
                        <div class="text-sm text-gray-500">Customer ID</div>
                        <div class="font-semibold text-gray-900">
                            {{ $customer->user_id }}
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <span
                            class="px-3 py-1 text-xs font-semibold rounded-full
                        {{ $customer->status === 'Active' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $customer->status }}
                        </span>
                    </div>

                </div>

                <!-- Divider -->
                <div class="my-4 border-t border-gray-200"></div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">

                    <div>
                        <div class="text-gray-500">Firstname</div>
                        <div class="font-medium text-gray-900">
                            {{ $customer->firstname }}
                        </div>
                    </div>

                    <div>
                        <div class="text-gray-500">Lastname</div>
                        <div class="font-medium text-gray-900">
                            {{ $customer->lastname }}
                        </div>
                    </div>

                    <div>
                        <div class="text-gray-500">Email</div>
                        <div class="font-medium text-gray-900 break-all">
                            {{ $customer->email ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="text-gray-500">Date Registered</div>
                        <div class="font-medium text-gray-900">
                            {{ $customer->created_at->format('Y-m-d') }}
                        </div>
                    </div>

                </div>

                <!-- Action Button -->
                <div class="mt-4 flex justify-end">
                    @php
                        $enID = $customer->getRawOriginal('user_id');
                    @endphp
                    <button type="button"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium transition"
                        data-bs-toggle="modal" data-bs-target="#viewCustomerModal" data-id="{{ $customer->user_id }}"
                        data-en="{{ $enID }}" data-firstname="{{ $customer->firstname }}"
                        data-lastname="{{ $customer->lastname }}" data-email="{{ $customer->email }}"
                        data-date="{{ $customer->created_at->format('Y-m-d') }}"
                        data-status="{{ $customer->status }}">

                        <img src="{{ asset('customerlist/vieww.png') }}" class="w-4 h-4">
                        View
                    </button>
                </div>

            </div>
        @endforeach

    </div>

</div>

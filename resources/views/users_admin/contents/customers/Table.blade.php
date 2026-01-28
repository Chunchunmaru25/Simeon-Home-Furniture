<div class="overflow-x-auto bg-gray-300 p-4 rounded-md">
    <table class="min-w-full border-collapse">
      <thead class="bg-gray-400">
        <tr class="text-left text-sm sm:text-base">
          <th class="p-2 whitespace-nowrap">Customer ID</th>
          <th class="p-2 whitespace-nowrap">Firstname</th>
          <th class="p-2 whitespace-nowrap">Lastname</th>
          <th class="p-2 whitespace-nowrap">Email</th>
          <th class="p-2 whitespace-nowrap">Date Registered</th>
          <th class="p-2 whitespace-nowrap">Status</th>
          <th class="p-2 whitespace-nowrap text-center">Actions</th>



        </tr>
      </thead>

      <tbody>
        @foreach($customers as $customer)
        <tr class="border-b border-gray-500 text-sm sm:text-base">
          <td class="p-2">{{ $customer->user_id }}</td>
          <td class="p-2">{{ $customer->firstname }}</td>
          <td class="p-2">{{ $customer->lastname }}</td>
          <td class="p-2">{{ $customer->email ?? '-' }}</td>
          <td class="p-2">{{ $customer->created_at->format('Y-m-d') }}</td>
          <td class="p-2 font-bold {{ $customer->is_active ? 'text-blue-600' : 'text-orange-500' }}">
            {{ $customer->is_active ? 'Active' : 'Inactive' }}
          </td>
          <td class="p-2 text-center">
            <button
              class="btn btn-sm btn-light border text-info"
              data-bs-toggle="modal"
              data-bs-target="#viewCustomerModal"
              data-id="{{ $customer->user_id }}"
              data-firstname="{{ $customer->firstname }}"
              data-lastname="{{ $customer->lastname }}"
              data-email="{{ $customer->email }}"
              data-date="{{ $customer->created_at->format('Y-m-d') }}"
              data-status="{{ $customer->is_active ? 'Active' : 'Inactive' }}">
              View
            </button>

            <form
              action="{{ route('customers.destroy', $customer->id) }}"
              method="POST"
              class="d-inline"
              onsubmit="return confirm('Delete this customer?')">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-light border text-danger">
                Delete
              </button>
            </form>

          </td>


        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
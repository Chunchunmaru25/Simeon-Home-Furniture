<script>
    const allOrdersUrl = "{{ route('orders.allorders') }}";
    const historyOrdersUrl = "{{ route('orders.History') }}";
</script>
<div class="bg-gray-200 p-4 sm:p-6 rounded-md">

    {{-- HEADER --}}
    <div class="row align-items-center mb-4 gy-3">

        {{-- LEFT : TITLE --}}
        <div class="col-12 col-lg-3">
            <div class="d-flex align-items-center gap-3">
                <div class="w-1 h-10 bg-primary rounded"></div>

                <div>
                    <h1 class="h3 fw-bold mb-0">
                        Customers List
                    </h1>
                    <small class="text-muted">
                        Overview of registered users
                    </small>
                </div>
            </div>
        </div>

        {{-- CENTER : SEARCH --}}
        <div class="col-12 col-lg-6">
            <form method="GET" action="{{ route('customers.list') }}" class="d-flex align-items-center gap-2">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer"
                    class="form-control form-control-sm">

                <button type="submit" class="btn btn-outline-secondary btn-sm px-3">
                    Search
                </button>

            </form>
        </div>


        {{-- RIGHT : EXPORT + FILTER --}}
        <div class="col-12 col-lg-3">
            <div class="d-flex flex-column flex-sm-row justify-content-lg-end gap-2">

                <a href="{{ route('customers.export') }}"
                    class="btn btn-light btn-sm border d-flex align-items-center justify-content-center" title="Export">
                    <img src="{{ asset('customerlist/exportt.png') }}" width="25" alt="Export">
                </a>

                <form method="GET" action="{{ route('customers.list') }}" class="d-flex gap-2">

                    <input type="date" name="date" value="{{ request('date') }}"
                        class="form-control form-control-sm">

                    <button type="submit" class="btn btn-secondary btn-sm">
                        Filter
                    </button>
                    <a href="{{ route('customers.list') }}" class="btn btn-outline-secondary btn-sm">
                        reset
                    </a>

                </form>
            </div>
        </div>

    </div>


    {{-- STATS BOXES of Customers --}}
    @include('users_admin.components.customer-list.Statsbox')


    {{-- TABLE --}}
    @include('users_admin.components.customer-list.Table')


    {{-- View Customer Modal --}}
    @include('users_admin.components.customer-list.Modal')

    {{-- View Modal - JS --}}
    <script src="{{ asset('customerlist/viewmodal.js') }}"></script>

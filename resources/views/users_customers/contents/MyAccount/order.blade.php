<!DOCTYPE html>
<html lang="en">

<head>
  <title>@include('layouts.client_info.bussname') - Shopping Cart</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="author" content="TemplatesJungle">
  <meta name="keywords"
    content="furniture, home furniture, modern furniture, office furniture, bedroom furniture, living room furniture, dining sets, sofas, chairs, tables, cabinets, wardrobes, beds, outdoor furniture, custom furniture, interior design, home decor, furniture store, augmented reality furniture, 3D furniture view">
  <meta name="description"
    content="Shop premium furniture with modern designs for your living room, bedroom, and office. Explore sofas, tables, and chairs in 3D with augmented reality.">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('layouts.css')
</head>


<body>
  @include('layouts.additional-sessions')

  @include('layouts.header')

  <section class="breadcrumb-option">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="breadcrumb__text breadcrumb-margin">
            <h4>My Account</h4>
            <div class="breadcrumb__links">
              <a href="./index.html">Home</a>
              <a href="./shop.html">Shop</a>
              <span>My Account</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section class="account-section py-2">
    <!-- MOBILE MENU BUTTON -->
    <div class="mobile-account-card d-lg-none">

      <div class="mobile-card-left">
        <h5>
          Hi, {{ $user->first_name ?? 'User' }}!
        </h5>
      </div>

      <button class="mobile-card-toggle" id="openAccountMenu">
        <img src="{{ asset('myacc/Sidebar.svg') }}" alt="menu">
      </button>

    </div>


    <div class="container">
      <div class="row g-4">

        @include('users_customers.contents.MyAccount.Sidebar')

        <!-- Online Order-->
        <!-- Online Orders -->
        <div class="col-lg-9 col-12">
          <div class="orders-card">

            <div class="orders-header">
              <h5>Online Orders</h5>
              <p>View your order history</p>
            </div>

            <div class="order-tabs">
              <button class="tab-btn active" data-tab="all">All</button>
              <button class="tab-btn" data-tab="to_ship">To Ship</button>
              <button class="tab-btn" data-tab="to_receive">To Receive</button>
              <button class="tab-btn" data-tab="completed">To Feedback</button>
            </div>

            <div class="order-list">

              {{-- SAFE CHECK IF $orders EXISTS --}}
              @php
              /*
              |--------------------------------------------------------------------------
              | BACKEND READY WITH MOCK FALLBACK
              |--------------------------------------------------------------------------
              | 1. If may $orders galing controller → yun ang gagamitin
              | 2. If wala → gagamit tayo mock data para ma-test UI
              */

              if (!isset($orders)) {

              $orders = collect([
              (object)[
              'id' => 1,
              'store_name' => 'Simeon Home',
              'status' => 'to_ship',
              'product_name' => 'Accent Relax Lounge Sofa',
              'color' => 'Beige',
              'material' => 'Fabric',
              'size' => '3 Seater',
              'price' => 900,
              'quantity' => 13,
              'image' => asset('images/sample-chair.jpg')
              ],
              (object)[
              'id' => 2,
              'store_name' => 'Simeon Home',
              'status' => 'to_receive',
              'product_name' => 'Wooden Dining Table Set',
              'color' => 'Walnut',
              'material' => 'Solid Wood',
              'size' => '6 Seater',
              'price' => 5200,
              'quantity' => 1,
              'image' => asset('images/sample-chair.jpg')
              ],
              (object)[
              'id' => 3,
              'store_name' => 'Simeon Home',
              'status' => 'completed',
              'product_name' => 'Luxury Sofa Bed',
              'color' => 'Gray',
              'material' => 'Leather',
              'size' => 'Queen',
              'price' => 12000,
              'quantity' => 1,
              'image' => asset('images/sample-chair.jpg')
              ],
              ]);
              }
              @endphp

              @forelse($orders as $order)

              <div class="order-item" data-status="{{ $order->status ?? 'to_ship' }}">

                <div class="order-top">
                  <span class="store-name">Simeon Home</span>
                  </span>

                  <span class="order-status
                            @if(($order->status ?? '') === 'to_ship') status-ship
                            @elseif(($order->status ?? '') === 'to_receive') status-receive
                            @elseif(($order->status ?? '') === 'completed') status-complete
                            @endif
                        ">
                    {{ ucfirst(str_replace('_',' ', $order->status ?? 'to_ship')) }}
                  </span>
                </div>

                <div class="order-body">
                  <img src="{{ $order->image ?? asset('images/sample-chair.jpg') }}"
                    class="order-img">

                  <div class="order-info">
                    <h6 class="product-name">
                      {{ $order->product_name ?? 'Sample Product Name' }}
                    </h6>

                    <div class="product-meta">
                      <span>Color: {{ $order->color ?? 'Beige' }}</span>
                      <span>Material: {{ $order->material ?? 'Fabric' }}</span>
                      <span>Size: {{ $order->size ?? 'Standard' }}</span>
                    </div>

                    <div class="product-price">
                      ₱{{ number_format($order->price ?? 0, 2) }}
                      <small> qty{{ $order->quantity ?? 1 }}</small>
                    </div>
                  </div>
                </div>

                <div class="order-actions">

                  {{-- CANCEL BUTTON --}}
                  @if(($order->status ?? '') === 'to_ship')
                  <button class="btn-cancel"
                    data-id="{{ $order->id ?? '' }}">
                    Cancel
                  </button>
                  @endif

                  {{-- FEEDBACK BUTTON --}}
                  @if(($order->status ?? '') === 'completed')
                  <button class="btn-feedback"
                    data-id="{{ $order->id ?? '' }}">
                    Write Feedback
                  </button>
                  @endif

                  <button class="btn-details"
                    data-id="{{ $order->id ?? '' }}">
                    Order Details
                  </button>

                </div>

              </div>

              @empty

              {{-- EMPTY STATE --}}
              <div class="empty-orders">
                <p>No orders found.</p>
              </div>

              @endforelse

            </div>

          </div>
        </div>


      </div>
    </div>
  </section>


  <link rel="stylesheet" href="{{ asset('myacc/Menu.css') }}">
  <link rel="stylesheet" href="{{ asset('myacc/Myaccount/Order.css') }}">

  <script>
    document.querySelectorAll('.tab-btn').forEach(button => {
      button.addEventListener('click', function() {

        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');

        const tab = this.dataset.tab;
        const items = document.querySelectorAll('.order-item');

        items.forEach(item => {
          if (tab === 'all') {
            item.style.display = 'block';
          } else {
            item.style.display =
              item.dataset.status === tab ? 'block' : 'none';
          }
        });
      });
    });
  </script>



  <script>
    window.APP = {
      guestUserId: "{{ request()->cookie('guest_user_id') ?? '' }}"
    };
  </script>

  <script src="{{ asset('js/admin/cookie.js') }}"></script>

  @include('layouts.footer')

  @include('layouts.additional-layouts')

  @include('layouts.js')
</body>

</html>
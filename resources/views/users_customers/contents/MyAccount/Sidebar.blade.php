  <!-- SIDEBAR -->
  <div class="col-lg-3 col-md-4 account-sidebar-wrapper">
      <div class="account-sidebar-clean shadow-sm" id="accountSidebar">
          <!-- USER -->
          <div class="account-user-clean">
              <div class="avatar-clean">
                  {{ strtoupper(substr($user->first_name ?? 'U', 0, 1)) }}
              </div>

              <div>
                  <h6 class="mb-0 fw-semibold">
                      Hej {{ Auth::user()->firstname ?? 'User' }}
                  </h6>

                  @php
                      $user = Auth::user();
                      $defaultAddressExists = App\Models\DeliveryAddress::where(
                          'user_id',
                          $user->getRawOriginal('user_id'),
                      )
                          ->where('default', true)
                          ->exists();
                  @endphp
                  @if ($defaultAddressExists)
                      <span class="verified-clean">
                          <i class="fa-solid fa-circle-check"></i> Verified
                      </span>
                  @else
                      <span style="color: red" class="verified-clean">
                          <i class="fa-solid fa-x"></i> Not Verified
                      </span>
                  @endif
              </div>
          </div>

          <!-- MENU -->
          <ul class="account-menu-clean">
              <li class="{{ request()->routeIs('MyAccount.overview') ? 'active' : '' }}">
                  <a href="{{ route('MyAccount.overview') }}">
                      <div class="left">
                          <i class="fa-solid fa-house"></i>
                          <span>Account Overview</span>
                      </div>
                      <i class="fa-solid fa-chevron-right arrow"></i>
                  </a>
              </li>

              <li class="{{ request()->routeIs('MyAccount.profile') ? 'active' : '' }}">
                  <a href="{{ route('MyAccount.profile') }}">
                      <div class="left">
                          <i class="fa-solid fa-user"></i>
                          <span>Profile details</span>
                      </div>
                      <i class="fa-solid fa-chevron-right arrow"></i>
                  </a>
              </li>

              <li class="{{ request()->routeIs('MyAccount.addresses') ? 'active' : '' }}">
                  <a href="{{ route('MyAccount.addresses') }}">
                      <div class="left">
                          <i class="fa-solid fa-location-dot"></i>
                          <span>Addresses</span>
                      </div>
                      <i class="fa-solid fa-chevron-right arrow"></i>
                  </a>
              </li>

              <li class="{{ request()->routeIs('MyAccount.wishlist') ? 'active' : '' }}">
                  <a href="{{ route('MyAccount.wishlist') }}">
                      <div class="left">
                          <i class="fa-solid fa-heart"></i>
                          <span>My Wishlist</span>
                      </div>
                      <i class="fa-solid fa-chevron-right arrow"></i>
                  </a>
              </li>

              <li class="{{ request()->routeIs('MyAccount.orders') ? 'active' : '' }}">
                  <a href="{{ route('MyAccount.orders') }}">
                      <div class="left">
                          <i class="fa-solid fa-box"></i>
                          <span>Online orders</span>
                      </div>
                      <i class="fa-solid fa-chevron-right arrow"></i>
                  </a>
              </li>

              <li class="{{ request()->routeIs('MyAccount.password') ? 'active' : '' }}">
                  <a href="{{ route('MyAccount.password') }}">
                      <div class="left">
                          <i class="fa-solid fa-lock"></i>
                          <span>Change password</span>
                      </div>
                      <i class="fa-solid fa-chevron-right arrow"></i>
                  </a>
              </li>

              <li class="danger">
                  <a href="{{ route('MyAccount.delete') }}">
                      <div class="left">
                          <i class="fa-solid fa-trash"></i>
                          <span>Delete account</span>
                      </div>
                      <i class="fa-solid fa-chevron-right arrow"></i>
                  </a>
              </li>
          </ul>

          <!-- DIVIDER -->
          {{-- <div class="sidebar-divider"></div> --}}


          <!-- FOOTER -->
          {{-- <div class="sidebar-footer">
            © {{ date('Y') }} Crafted Classic
          </div> --}}

      </div>
  </div>


  <div class="account-backdrop" id="accountBackdrop"></div>
  <link rel="stylesheet" href="{{ asset('myacc/Sidebar.css') }}">
  <script src="{{ asset('myacc/Sidebar.js') }}"></script>

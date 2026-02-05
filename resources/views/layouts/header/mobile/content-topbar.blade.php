<ul class="topbar-mobile">
    <li>
        <div class="left-top-bar">
            Enjoy Free Shipping on Orders Over ₱20,000
        </div>
    </li>

    <li>
        <div class="right-top-bar flex-w h-full">
            <a href="#" class="flex-c-m p-lr-10 trans-04">
                Help & FAQs
            </a>

            @auth
                <a href="{{ route('MyAccount.index') }}" class="flex-c-m trans-04 p-lr-25" style="cursor: pointer;">
                    My Account
                </a>
            @else
                <a class="js-my-account flex-c-m trans-04 p-lr-25" style="cursor: pointer;">
                    My Account
                </a>
            @endauth
            {{-- 
            <a href="#" class="flex-c-m p-lr-10 trans-04">
                EN
            </a>

            <a href="#" class="flex-c-m p-lr-10 trans-04">
                USD
            </a> --}}

            @auth
                <a href="{{ route('logout') }}" class="flex-c-m trans-04 p-lr-25">
                    Logout
                </a>
            @endauth

        </div>
    </li>
</ul>

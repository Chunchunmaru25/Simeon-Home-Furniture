<?php

?>
<!-- Icon Desktop -->
<div class="wrap-icon-header flex-w flex-r-m">
    {{-- SEARCH DESKTOP --}}
    <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 js-show-modal-search">
        <i class="zmdi zmdi-search"></i>
    </div>

    {{-- CART DESKTOP --}}
    @auth
        <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart" data-notify="2">
            <i class="zmdi zmdi-shopping-cart"></i>
        </div>
    @else
        <div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 js-show-cart">
            <i class="zmdi zmdi-shopping-cart"></i>
        </div>
    @endauth

    {{-- FAVORITE DESKTOP --}}
    @auth
        <a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti"
            data-notify="0">
            <i class="zmdi zmdi-favorite-outline"></i>
        </a>
    @else
        <a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11">
            <i class="zmdi zmdi-favorite-outline"></i>
        </a>
    @endauth
</div>

@php
    $requestType = null;

    if (request()->has('H_K2')) {
        $requestType = 'H_K2';
    } elseif (request()->has('S_2KP')) {
        $requestType = 'S_2KP';
    } elseif (request()->has('D_7XZ')) {
        $requestType = 'D_7XZ';
    } elseif (request()->has('W_4LK')) {
        $requestType = 'W_4LK';
    } elseif (request()->has('Y_9QJ')) {
        $requestType = 'Y_9QJ';
    } elseif (request()->has('I_3TR')) {
        $requestType = 'I_3TR';
    } elseif (request()->has('C_8MV')) {
        $requestType = 'C_8MV';
    } elseif (request()->has('I_1NB')) {
        $requestType = 'I_1NB';
    } elseif (request()->has('B_5GF')) {
        $requestType = 'B_5GF';
    } else {
        dd('Invalid');
    }
@endphp
@if ($requestType === 'H_K2')
    @include('users_admin\components\collection\Edit\hero')
@elseif ($requestType === 'S_2KP')
    @include('users_admin\components\collection\Edit\shop')
@elseif ($requestType === 'D_7XZ')
    @include('users_admin\components\collection\Edit\showcase')
@elseif ($requestType === 'W_4LK')
    @include('users_admin\components\collection\Edit\weekly')
@elseif ($requestType === 'Y_9QJ')
    Y_9QJ
    @include('users_admin\components\collection\Edit\why')
@elseif ($requestType === 'I_3TR')
    I_3TR
    @include('users_admin\components\collection\Edit\interior')
@elseif ($requestType === 'C_8MV')
    C_8MV
    @include('users_admin\components\collection\Edit\card')
@elseif ($requestType === 'I_1NB')
    I_1NB
    @include('users_admin\components\collection\Edit\instagram')
@elseif ($requestType === 'B_5GF')
    B_5GF
    @include('users_admin\components\collection\Edit\blog')
@endif

@if (Session::has('message'))
    <p class="fm-alert fm-alert--{{ Session::get('alert') }}" role="alert">{{ Session::get('message') }}</p>
@elseif ($errors->any())
    <p class="fm-alert" role="alert">{{ $errors->first() }}</p>
@endif

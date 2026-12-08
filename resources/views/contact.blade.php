@php
    $num= 23;
    $h = 0;
@endphp






<h1>contact page</h1>

{{-- @isset($h)
<p>v value exist {{$h}}</P>
    
@endisset --}}

@empty($h)
    <p>h is empty{{$h}}</P>
@endempty

@if ($num > 20)
<p>number is greater then 20</p>    
@else
    <p>number is less then 20</p>
@endif
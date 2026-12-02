<a href="/">ke landing page lagi</a> 
ini top bar 


@if(auth()->check())
    <p>Halo, {{ auth()->user()->name }}
    </p>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
    <button type="submit">logout</button>
</form>
@else
    <a href="/login">login</a> 
    <a href="register"> reggiestar</a> 
@endif

<br>



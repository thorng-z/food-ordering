@foreach($foods as $food)
<div class="card">
    <img src="{{ asset('storage/'.$food->image) }}">
    <h3>{{ $food->name }}</h3>
    <p>${{ $food->price }}</p>

    <form method="POST" action="/cart/add/{{ $food->id }}">
        @csrf
        <button>Add to Cart</button>
    </form>
</div>
@endforeach

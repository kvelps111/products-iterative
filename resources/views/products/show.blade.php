<x-layout :title="$product->name">
    <h1>{{ $product->name }}</h1>
    <p>Daudzums: {{ $product->quantity }}</p>
    <p>{{ $product->description }}</p>
    <p>Derīguma termiņš: {{ $product->expiration_date?->format('d.m.Y') ?? '—' }}</p>
    <p>Statuss: {{ ucfirst($product->status) }}</p>

    <h2>Birkas</h2>
    @if($product->tags->isEmpty())
        <p>Šim produktam vēl nav pievienotas birkas.</p>
    @else
        <ul>
            @foreach($product->tags as $tag)
                <li>{{ $tag->name }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.attachTags', $product) }}" method="POST" style="margin-top: 1em;">
        @csrf
        <label for="tags">Pievienot birkas (komatiem atdalītas):</label><br>
        <input type="text" name="tags[]" id="tags" placeholder="piem. svaigs, akcija">
        <button type="submit">Pievienot</button>
    </form>

    <div style="margin-top: 1em;">
        <a href="{{ route('products.edit', $product) }}">Rediģēt</a> |
        <a href="{{ route('products.index') }}">Atpakaļ</a>
    </div>
</x-layout>

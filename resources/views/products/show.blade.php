<x-layout :title="$product->name">
    <h1>{{ $product->name }}</h1>
    <p>Daudzums: {{ $product->quantity }}</p>
    <p>{{ $product->description }}</p>
    <p>Derīguma termiņš: {{ $product->expiration_date?->format('d.m.Y') ?? '—' }}</p>
    <p>Statuss: {{ ucfirst($product->status) }}</p>

    <h2>Birkas</h2>
<div id="tag-list">
    @foreach($product->tags as $tag)
        <span class="tag-item">
            {{ $tag->name }}
            <button type="button" class="remove-tag" data-tag="{{ $tag->name }}">×</button>
        </span>
    @endforeach
</div>

<input type="text" id="tag-input" placeholder="Raksti birku...">
<ul id="autocomplete-results"></ul>

<form id="update-form" action="{{ route('products.update', $product) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="hidden" name="tags" id="tags-hidden">
    <button type="submit">Update</button>
</form>



    <div style="margin-top: 1em;">
        <a href="{{ route('products.edit', $product) }}">Rediģēt</a> |
        <a href="{{ route('products.index') }}">Atpakaļ</a>
    </div>
</x-layout>

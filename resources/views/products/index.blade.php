@extends("layouts.app")

@section("title", "Product list")
@section("content")
	<section class="products-page" aria-labelledby="products-heading">
		<header class="products-page__intro">
			<div>
				<span class="eyebrow">The store</span>
				<h1 id="products-heading">Discover something special.</h1>
				<p>Browse the products in our collection and find your next favorite.</p>
			</div>
			<a class="button" href="{{ route("products.create") }}">Add a product</a>
		</header>

		<section aria-labelledby="products-list-heading">
			<div class="products-section__heading">
				<h2 id="products-list-heading">All products</h2>
				<p>{{ $products->count() }} {{ $products->count() === 1 ? "product" : "products" }}</p>
			</div>

			@if ($products->isEmpty())
				<div class="empty-state">
					<h2>Your collection is ready to grow</h2>
					<p>Add your first product and it will appear here.</p>
					<a class="button" href="{{ route("products.create") }}">Create a product</a>
				</div>
			@else
				<div class="product-grid">
					@foreach ($products as $product)
						<article class="product-card">
							<div class="product-card__media">
								@if ($product->image)
									<img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy">
								@else
									<span class="product-card__placeholder">No image available</span>
								@endif
							</div>
							<div class="product-card__content">
								<div class="product-card__topline">
									<h3>{{ $product->name }}</h3>
									<span class="product-card__price">{{ number_format((float) $product->price, 2) }}</span>
								</div>
								<p class="product-card__description">{{ $product->description ?: "No description available." }}</p>
								<div class="product-card__footer">
									{{-- <span class="product-card__id">Product #{{ $product->id }}</span> --}}
									<div class="product-card__actions">
										<a class="button product-card__edit-button" href="{{ route("products.edit", $product) }}" aria-label="Edit {{ $product->name }}">Edit</a>
										<form action="{{ route("products.delete", $product) }}" method="post" class="product-card__delete-form" onsubmit="return confirm('Delete this product? This cannot be undone.');">
											@csrf
											@method("DELETE")
											<button class="button button--danger product-card__edit-button" type="submit" aria-label="Delete {{ $product->name }}">Delete</button>
										</form>
									</div>
								</div>
							</div>
						</article>
					@endforeach
				</div>
			@endif
		</section>
	</section>
@endsection

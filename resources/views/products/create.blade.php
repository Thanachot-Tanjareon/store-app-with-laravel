@extends("layouts.app")

@section("title", "Create a new product")
@section("content")
	<section class="form-page" aria-labelledby="product-form-heading">
		<header class="form-page__intro">
			<span class="eyebrow">Product management</span>
			<h1 id="product-form-heading">Add a product</h1>
			<p>Share a new find with your collection. Add the details below to get started.</p>
		</header>

		<div class="create-product-form-container">
			<form action="{{ route("products.store") }}" method="post" class="product-form">
				@csrf
				<div class="product-form__field">
					<label for="name">Product name</label>
					<input id="name" type="text" name="name" class="field" value="{{ old("name") }}" placeholder="e.g. Everyday ceramic mug" required>
				</div>
				<div class="product-form__field">
					<label for="price">Price</label>
					<input id="price" type="number" name="price" class="field" value="{{ old("price") }}" min="0" step="0.01" placeholder="0.00" required>
				</div>
				<div class="product-form__field">
					<label for="description">Description</label>
					<textarea id="description" name="description" class="field field--textarea" rows="4" placeholder="What makes this product special?" required>{{ old("description") }}</textarea>
				</div>
				<div class="product-form__field">
					<label for="imageURL">Image URL</label>
					<input id="imageURL" type="url" name="imageURL" class="field" value="{{ old("imageURL") }}" placeholder="https://example.com/image.jpg" required>
				</div>
				<div class="product-form__actions">
					<a class="button button--quiet" href="{{ route("products.index") }}">Cancel</a>
					<button class="button" type="submit">Create product</button>
				</div>
			</form>
		</div>
	</section>
@endsection

@extends("layouts.app")

@section("title", "Edit product")
@section("content")
	<section class="form-page" aria-labelledby="product-form-heading">
		<header class="form-page__intro">
			<span class="eyebrow">Product management</span>
			<h1 id="product-form-heading">Edit your product</h1>
			<p>Update the details below to keep your collection up to date.</p>
		</header>

		<div class="create-product-form-container">
			<form action="{{ route("products.update", $product->id) }}" method="post" class="product-form">
				@csrf
				@method("PUT")
				<div class="product-form__field">
					<label for="name">Product name</label>
					<input id="name" type="text" name="name" value="{{ old("name", $product->name) }}" class="field" placeholder="e.g. Everyday ceramic mug" required>
				</div>
				<div class="product-form__field">
					<label for="price">Price</label>
					<input id="price" type="number" name="price" value="{{ old("price", $product->price) }}" class="field" min="0" step="0.01" placeholder="0.00" required>
				</div>
				<div class="product-form__field">
					<label for="description">Description</label>
					<textarea id="description" name="description" class="field field--textarea" rows="4" placeholder="What makes this product special?" required>{{ old("description", $product->description) }}</textarea>
				</div>
				<div class="product-form__field">
					<label for="imageURL">Image URL</label>
					<input id="imageURL" type="url" name="imageURL" value="{{ old("imageURL", $product->image) }}" class="field" placeholder="https://example.com/image.jpg" required>
				</div>
				<div class="product-form__actions">
					<a class="button button--quiet" href="{{ route("products.index") }}">Cancel</a>
					<button class="button" type="submit">Save changes</button>
				</div>
			</form>
		</div>
	</section>
@endsection

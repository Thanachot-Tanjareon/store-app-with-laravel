@extends("layouts.app")

@section("title", "Create a new product")
@section("content")
	<div class="create-product-form-container">
		<form action="{{route("products.store")}}" method="post">
			@csrf
			<input type="text" name="name" class="field" placeholder="Name..." required>
			<input type="number" name="price" class="field" placeholder="Price.." required>
			<input type="text" name="description" class="field" placeholder="Description..." required>
			<input type="text" name="imageURL" class="field" placeholder="Image URL..." required>
			<button type="submit">Create</button>
		</form>
	</div>
@endsection

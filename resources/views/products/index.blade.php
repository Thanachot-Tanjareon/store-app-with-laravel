@extends("layouts.app")

@section("title", "Product list")
@section("content")
	<table style="border: 1px solid black">
		<tr>
			<th>ID</th>
			<th>Name</th>
			<th>Description</th>
			<th>Price</th>
			<th>Image</th>
		</tr>
		<tbody>
			@foreach ($products as $product)
				<tr>
					<td>{{$product->id}}</td>
					<td>{{$product->name}}</td>
					<td>{{$product->description}}</td>
					<td>{{$product->price}}</td>
					<td>
						<img src="{{$product->image}}" alt="{{$product->description}}">
					</td>
				</tr>
			@endforeach
		</tbody>
	</table>
@endsection

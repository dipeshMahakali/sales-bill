@extends("layout.app")
@section("content")
<div class="frmcontainer container">
    <h1 class="text-center">Product Master</h1>
    <form method="post" action="{{route('product.store')}}">
    @csrf
        <div class="row mb-3">
            <label for="inputName" class="col-sm-2 col-form-label">Product Name</label>
            <div class="col-sm-10">
                <input type="text" name="productname" class="form-control" id="inputName" placeholder="Enter Product Name">
            </div>
        </div><div class="row mb-3">
            <label for="inputUName" class="col-sm-2 col-form-label">Unit Name</label>
            <div class="col-sm-10">
                <input type="text" name="unitname" class="form-control" id="inputUName" placeholder="Enter Unit Name">
            </div>
        </div>
        <div class="row">
            <div class="col-sm-10 offset-sm-2">
                <button type="submit" name="sbt" class="btn btn-primary">Add Product</button>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </form>
</div>
@endsection

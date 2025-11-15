@extends("layout.app")
@section("content")
<div class="frmcontainer container">
    <h1 class="text-center">Customer Master</h1>
    <form method="post" action="{{route('customer.store')}}">
    @csrf
        <div class="row mb-3">
            <label for="inputName" class="col-sm-2 col-form-label">Customer Name</label>
            <div class="col-sm-10">
                <input type="text" name="customername" class="form-control" id="inputName" placeholder="Enter Customer Name">
            </div>
        </div>
        <div class="row">
            <div class="col-sm-10 offset-sm-2">
                <button type="submit" name="sbt" class="btn btn-primary">Add Customer</button>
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

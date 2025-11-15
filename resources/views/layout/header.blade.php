<div class="m-4">
    <nav class="navbar navbar-expand-lg navbar-light bg-dark">
        <div class="container-fluid">
            <a href="#" class="navbar-brand text-white">Shree Mahakali</a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Master
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="{{route('product.index')}}" class="nav-item nav-link active">Product</a></li>
                        <li><a href="{{route('customer.index')}}" class="nav-item nav-link ">Customer</a></li>
                        {{-- <li><a href="{{route('student.edit')}}" class="nav-item nav-link ">Edit Student</a></li> --}}
                        {{-- <li><a href="#" class="nav-item nav-link " tabindex="-1">Reports</a></li> --}}
                    </ul>
                </div>
                &nbsp;&nbsp;&nbsp;
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Make Sale Bill
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="{{route('bill.index')}}" class="nav-item nav-link active">Bill Detail</a></li>
                        <li><a href="{{route('bill.list')}}" class="nav-item nav-link active">Register</a></li>

                    </ul>
                </div>
                <div class="navbar-nav ms-auto">
                    <a href="#" class="nav-item nav-link text-white">Login</a>
                </div>
            </div>
        </div>
    </nav>
</div>

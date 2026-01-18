@extends('admin.admin_master')
@section('admin')


<div class="content">

    <!-- Start Content-->
    <div class="container-xxl">

        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Edit WareHouse</h4>
            </div>

            <div class="text-end">
                <ol class="breadcrumb m-0 py-0">
                    
                    <li class="breadcrumb-item active">Edit Edit Warehouse</li>
                </ol>
            </div>
        </div>

        <!-- Form Validation -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Edit Warehouse</h5>
                    </div><!-- end card header -->

    <div class="card-body">
        <form action="{{ route('update.warehouse') }}" method="post" class="row g-3" >
         @csrf

         <input type="hidden" name="id" value="{{ $warehouse->id }}">   
         <div class="col-md-6">
                <label for="validationDefault01" class="form-label">WareHouse Name</label>
                <input type="text" class="form-control" name="name" value="{{ $warehouse->name }}" >
            </div>
            <div class="col-md-6">
                <label for="validationDefault01" class="form-label">WareHouse Email</label>
                <input type="email" class="form-control" name="email" value="{{ $warehouse->email }}" >
            </div>
            <div class="col-md-6">
                <label for="validationDefault01" class="form-label">WareHouse Phone</label>
                <input type="text" class="form-control" name="phone" value="{{ $warehouse->phone }}" >
            </div>
            <div class="col-md-6">
                <label for="validationDefault01" class="form-label">WareHouse City</label>
                <input type="text" class="form-control" name="city" value="{{ $warehouse->city }}" >
            </div>
            
              
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Save Change</button>
            </div>
        </form>
    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->

          
        </div>

        

    </div> <!-- container-fluid -->

</div>






@endsection
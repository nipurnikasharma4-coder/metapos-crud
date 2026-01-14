@extends('Admin.app')
@section('content')
    <div class="content-body">
        <div class="row page-titles mx-0">
            <div class="col p-md-0">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Edit</a></li>
                </ol>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">Edit</h3>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
                </div>
                    <form  action="{{route('update-master',@$allslides->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <div class="">                              
                             
                                    <input type="hidden" name="id" value="{{@$allslides->id}}" >
                                    
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="email">Title<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="title" name="title" value="{{@$allslides->title}}"  >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="email">Short Title<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="short_title" name="short_title" value="{{@$allslides->short_title}}"  >
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="status">status<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                        <input type="radio" id="active" name="status" value="1" {{ @$allslides->status == 1 ? 'checked' : '' }}>
                                                <label for="active">Active</label><br>
                                                <input type="radio" id="deactive" name="status" value="0" {{ @$allslides->status == 0 ? 'checked' : '' }}>
                                                <label for="deactive">Inactive</label><br>
                                    </div>
                                    </div>                                 
                                    
                                    
                                    
                                    
                                    <button type="submit" class="btn btn-info wave-effect waves-light">Update</button>
                                  
                            </div>
                        </div>
                    </div>
                    </form>
                    
                
                </div>
            </div>
  </div>
</div>
    
  
@endsection

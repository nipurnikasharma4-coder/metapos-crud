@extends('Admin.app')
@section('content')
    <div class="content-body">
        <div class="row page-titles mx-0">
            <div class="col p-md-0">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('home')}}">Dashboard</a></li>
                    {{-- <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li> --}}
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Our heading</a></li>
                </ol>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">Our headings</h3>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
                </div>
                    <form  action="{{route('add-master')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="card">
                        <div class="card-body">
                            <div class="">                              
                             
                                    <input type="hidden" name="id" >
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="username">Title<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="title" name="title"  >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="username">Short title<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text" class="form-control" id="short_title" name="short_title" >
                                        </div>
                                    </div>
                                    
                                   <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="status">status<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                
                                                <input type="radio" id="active" name="status" value="1">
                                                <label for="active">Active</label><br>
                                                <input type="radio" id="deactive" name="status" value="0">
                                                <label for="deactive">Inactive</label><br>
                                            </div>
                                    </div>
                                    
                                    
                                    
                                    <button type="submit" class="btn btn-info wave-effect waves-light">Add</button>
                                  
                            </div>
                        </div>
                    </div>
                    </form>
                    <hr>
                <h4 class="mt-5 mb-4">Client List</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>                            
                            <th>title</th> 
                            <th>short_title</th>                                                   
                            
                            <th>status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        @foreach($allslides as $slide)                        
                        <tr>
                            <td>{{ $slide->id }}</td>                            
                            <td>{{ $slide->title }}</td> 
                            <td>{{$slide->short_title}}</td>                                                 
                                                       
                            <td>
                                @if($slide->status == 1)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                             </td>
                             <td>
                                <a href="{{ route('edit-master', $slide->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{$allslides->links()}}
                </div>
            </div>
        
            
  </div>
</div>        

    
  
@endsection

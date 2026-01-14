@extends('Admin.app')
@section('content')
        <div class="content-body">
            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('home')}}">Dashboard</a></li>
                        {{-- <li class="breadcrumb-item"><a href="javascript:void(0)">Dashboard</a></li> --}}
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">Settings</a></li>
                    </ol>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="mb-0">Settings</h3>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
                    </div>
                        <form  action="{{route('add-setting')}}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="card">
                            <div class="card-body">
                                <div class="">                              

                                        <input type="hidden" name="id" >
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="username">email<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="email" name="email">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="username">phone<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="phone" name="phone">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="description">description<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="description" name="description">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="username">address<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="address" name="address" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="facebook">Facebook <span class="text-danger">*</span></label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="facebook_link" name="facebook_link">

                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="username">Twitter <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="twitter_link" name="twitter_link" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="username">WhatsApp <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="whatsapp_link" name="whatsapp_link" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="username">Instagram <span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text" class="form-control" id="instagram_link" name="instagram_link" >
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
                                        <div class="row">
                                        <label class="col-lg-4 col-form-label" for="image">image<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="file" class="form-control" id="image" name="image" >
                                        </div>
                                    </div>

                                    <div class="row mb -3">
                                        <label for ="example-text-input" class="col-sm-2 col-form-label"></label>
                                        <div class="col-sm-10">
                                            <img id="showImage" class="rounded avatar-lg" src="{{(!empty($data->image))?url('upload/portfolio_slide/'.$data->image):url('upload/no_image.jpg')}}" alt="Card image cap" style="width: 80px">
                                        </div>
                                    </div>  



                                    <button type="submit" class="btn btn-info wave-effect waves-light">Add</button>

                                </div>
                            </div>
                        </div>
                        </form>
                        <hr>
                    <h4 class="mt-5 mb-4">Settings</h4>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th> 
                                <th>email</th>                           
                                <th>phone</th>
                                <th>description</th>
                                <th>address</th>
                                <th>Facebook </th>
                                <th>Twitter </th>                                                       
                                <th>WhatsApp </th>
                                <th>Instagram </th>                                
                                <th>image</th>
                                <th>status</th>                                
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($allslides as $slide)                        
                                <tr>
                                    <td>{{ $slide->id }}</td> 
                                    <td>{{$slide->email}}</td>
                                    <td>{{$slide->phone}}</td> 
                                    <td>{{$slide->description}}</td>                          
                                    <td>{{ $slide->address}}</td> 
                                    <td>
                                        @if($slide->facebook_link)
                                            <a href="{{ $slide->facebook_link }}"  title="Facebook">
                                                <i class="fab fa-facebook-f text-primary"></i>
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if($slide->twitter_link)
                                            <a href="{{ $slide->twitter_link }}" target="_blank" title="Twitter">
                                                <i class="fab fa-twitter text-info"></i>
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if($slide->whatsapp_link)
                                            <a href="{{ $slide->whatsapp_link }}" target="_blank" title="WhatsApp">
                                                <i class="fab fa-whatsapp text-success"></i>
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if($slide->instagram_link)
                                            <a href="{{ $slide->instagram_link }}" target="_blank" title="Instagram">
                                                <i class="fab fa-instagram text-danger"></i>
                                            </a>
                                        @endif
                                    </td>
                                    
                                    <td>
                                <img src="{{ (!empty($slide->image)) ? asset($slide->image) : url('upload/no_image.jpg') }}" 
                                     alt="Slide Image" width="80">
                            </td>

                                    <td>
                                        @if($slide->status == 1)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                     </td>
                                    <td>
                                        <a href="{{ route('edit-setting', $slide->id) }}" class="btn btn-sm btn-primary">Edit</a>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
      </div>
    </div>    
<script>
        const inputImg = document.getElementById('image');
        const img = document.getElementById('showImage');
 
        function getImg(event) {
 
            const file = event.target.files[0];
 
            let url = window.URL.createObjectURL(file);
 
            img.src = url
        }
 
        inputImg?.addEventListener('change', getImg);
</script>
@endsection

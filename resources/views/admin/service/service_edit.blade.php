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
                    <form  action="{{route('update-service',@$allslides->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <div class="">
                                
                             
                                    <input type="hidden" name="id" value="{{@$allslides->id}}" >
                                    
                                    <!-- <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="description">title<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="title" value="{{@$allslides->title}}" name="title" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="description">Short title<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="short_title" value="{{@$allslides->short_title}}" name="short_title" >
                                        </div>
                                    </div> -->
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="description">description<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="description" value="{{@$allslides->description}}" name="description">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="description">Detail<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="detail" value="{{@$allslides->detail}}" name="detail" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="status">status<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                        <input type="radio" id="active" name="status" value="1" {{ @$allslides->status == 1 ? 'checked' : '' }}>
                                                <label for="active">Activate</label><br>
                                                <input type="radio" id="deactive" name="status" value="0" {{ @$allslides->status == 0 ? 'checked' : '' }}>
                                                <label for="deactive">Deactivate</label><br>
                                    </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-lg-4 col-form-label" for="sliderimage">SliderImage<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="file" class="form-control" id="image" value="{{@$allslides->image}}"name="image">
                                        </div>
                                    </div>

                                    <div class="row mb -3">
                                        <label for ="example-text-input" class="col-sm-2 col-form-label"></label>
                                        <div class="col-sm-10">
                                            <img id="showImage" class="rounded avatar-lg" src="{{(!empty($allslides->image))?url($allslides->image):url('upload/no_image.jpg')}}" alt="Card image cap" style="width:80px">
                                        </div>
                                    </div>                                   
                                    
                                    <button type="submit" class="btn btn-info wave-effect waves-light">Update</button>
                                  
                            </div>
                        </div>
                    </div>
                    </form>
                    <hr>
                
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

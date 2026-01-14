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
                    <form  action="{{route('update-setting',@$allslides->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <div class="">                              
                             
                                    <input type="hidden" name="id" value="{{@$allslides->id}}" >
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="email">email<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="email" name="email" value="{{@$allslides->email}}" >
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="email">phone<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="phone" name="phone" value="{{@$allslides->phone}}" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="description">description<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="description" name="description" value="{{@$allslides->description}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="email">address<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="address" name="address" value="{{@$allslides->address}}" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="email">Facebook<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="facebook_link" name="facebook_link" value="{{@$allslides->facebook_link}}" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="email">Twitter<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="twitter_link" name="twitter_link" value="{{@$allslides->twitter_link}}" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="email">WhatsApp<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="whatsapp_link" name="whatsapp_link" value="{{@$allslides->whatsapp_link}}" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-form-label" for="email">Instagram<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="text"  class="form-control" id="instagram_link" name="instagram_link" value="{{@$allslides->instagram_link}}" >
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
                                    <div class="row">
                                        <label class="col-lg-4 col-form-label" for="image">SliderImage<span class="text-danger">*</span>
                                        </label>
                                        <div class="col-lg-6">
                                            <input type="file" class="form-control" id="image" value="{{@$allslides->image}}"name="image" placeholder="...your image">
                                        </div>
                                    </div>

                                    <div class="row mb -3">
                                        <label for ="example-text-input" class="col-sm-2 col-form-label"></label>
                                        <div class="col-sm-10">
                                            <img id="showImage" class="rounded avatar-lg" src="{{(!empty($allslides->image))?url($allslides->image):url('upload/no_image.jpg')}}" alt="Card image cap" style="width: 80px">
                                        </div>
                                    </div>                   
                                                                                                                                            
                                                                     
                                    <button type="submit" class="btn btn-info wave-effect waves-light">Update</button>
                                  
                            </div>
                        </div>
                    </div>
                    </form>
                    
                
                </div>
            </div>
        
            <!-- row -->
                
           
            <!-- #/ container -->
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

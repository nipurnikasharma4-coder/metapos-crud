@extends('Admin.app')
@section('content')
        <div class="content-body">
            <div class="row page-titles mx-0">
                <div class="col p-md-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('home')}}">Dashboard</a></li>                       
                        <li class="breadcrumb-item active"><a href="javascript:void(0)">About</a></li>
                    </ol>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="mb-0">About</h3>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
                    </div>
                        <form  action="{{route('add-about')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body">
                                <div class="">
                                        <input type="hidden" name="id" >

                                        <!-- <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="title">title<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text"  class="form-control" id="title" name="title" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="title">Short Title<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text"  class="form-control" id="short_title" name="short_title" >
                                            </div>
                                        </div> -->
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="description">description<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text"  class="form-control" id="description" name="description" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="title">Detail<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="text"  class="form-control" id="detail" name="detail" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-4 col-form-label" for="status">status<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                
                                                <input type="radio" id="active" name="status" value="1">
                                                <label for="active">Active</label><br>
                                                <input type="radio" id="deactive" name="status" value="0">
                                                <label for="deactive">Deactive</label><br>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label class="col-lg-4 col-form-label" for="image">Image<span class="text-danger">*</span>
                                            </label>
                                            <div class="col-lg-6">
                                                <input type="file" class="form-control" id="image" name="image">
                                            </div>
                                        </div>

                                        <div class="row mb -3">
                                            <label for ="example-text-input" class="col-sm-2 col-form-label"></label>
                                            <div class="col-sm-10">
                                                <img id="showImage" class="rounded avatar-lg" src="{{(!empty($data->image)) ? url('upload/company_slide/' . $homeslide->image) : url('upload/no_image.jpg')}}" alt="Card image cap" style="width: 80px">
                                            </div>
                                        </div>


                                        <button type="submit" class="btn btn-info wave-effect waves-light">Add</button>

                                </div>
                            </div>
                        </div>
                        </form>
                        <hr>
                    <h4 class="mt-5 mb-4">Abouts</h4>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <!-- <th>title</th>
                                <th>short title</th> -->
                                <th>description</th>
                                <th>detail</th>
                                <th>image</th>
                                <th>status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($allslides as $slide)

                            <tr>
                                <td>{{ $slide->id }}</td>
                                <!-- <td>{{ $slide->title }}</td>
                                <td>{{ $slide->short_title }}</td> -->
                                <td>{{ $slide->description }}</td>
                                <td>{{ $slide->detail }}</td>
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
                                    <a href="{{ route('edit-about', $slide->id) }}" class="btn btn-sm btn-primary">Edit</a>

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

@extends('layouts.master')

@section('title','Upload Image')

@push('css')
  <link rel="stylesheet" href="{{ asset('/css/croppie.min.css')}}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('breadcrumb')
  <div class="app-title">
    <div>
      <h1><i class="fa fa-th-list"></i> Employee Image</h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item active">Employee Image</li>
    </ul>
  </div>
@endsection

@section('content')
    <div class="col-md-12">
      <div class="tile">
        <div class="tile-title-w-btn">
          <h3 class="title text-primary">Please upload your Image</h3>
        </div>
        <div class="tile-body">
          <div class="row">

            <div class="col-md-4 text-center">

            <div id="upload-demo"></div>

            </div>

            <div class="col-md-4" style="padding:5%;">

              <strong class="h5 text-primary">Select image to crop:</strong>

              <!-- <input type="file" id="image"> -->
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="image">
                <label class="custom-file-label" for="customFile">Choose file</label>
              </div>

              <button class="btn btn-primary btn-block upload-image" style="margin-top:2%">Upload Image</button>

            </div>

            <div class="col-md-4">
              <input type="hidden" id="id" value="{{ $id }}">
            <div id="preview-crop-image" style="background:#9d9d9d;width:300px;padding:50px 50px;height:300px;"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection

@push('js')
  <script src="{{ asset('/js/croppie.js')}}"></script>

  <script type="text/javascript">
    $('#upload-demo').hide();

    $.ajaxSetup({

      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    var resize = $('#upload-demo').croppie({

        enableExif: true,

        enableOrientation: true,    

        viewport: { 
            width: 200,

            height: 200,

            type: 'squer'
        },

        boundary: {
            width: 300,

            height: 300
        }
    });
    $('#image').click(function(){
      $('#upload-demo').show();
    })

    $('#image').on('change', function () { 

      var reader = new FileReader();

        reader.onload = function (e) {

          resize.croppie('bind',{

            url: e.target.result

          }).then(function(){

            console.log('jQuery bind complete');

          });
        }
        reader.readAsDataURL(this.files[0]);
    });

    $('.upload-image').on('click', function (ev) {

      resize.croppie('result', {

        type: 'canvas',

        size: 'viewport'

      }).then(function (img) {
          var id = $('#id').val();
          html = '<img src="' + img + '" />';
         // console.log(img);
          $("#preview-crop-image").html(html);

        $.ajax({
          url: "{{ route('supplier.image_upload') }}",
          type: "POST",
          data: {
            "image":img , "id":id, 
          },
          success:function (data) {
              
            window.location.href = "{{ route('supplier.index')}}";
              
          }
        });
      });
    });

    /* Toastr Massage Section Start */
    @if(Session::has('message'))
    var type = "{{Session::get('alert-type','info')}}"
    switch (type) {
        case 'info':
            toastr.info("{{ Session::get('message') }}");
            break;
        case 'success':
            toastr.success("{{ Session::get('message') }}");
            break;
        case 'warning':
            toastr.warning("{{ Session::get('message') }}");
            break;
        case 'error':
            toastr.error("{{ Session::get('message') }}");
            break;
    }
    @endif
  </script>
@endpush
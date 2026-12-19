@extends('layouts.master')

@section('title','Profile')

@push('css')
  <link rel="stylesheet" href="{{ asset('/css/croppie.min.css')}}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush
@section('content')
 <input type="hidden" name="" value="{{ csrf_token()}}" id="token">
   <div class="row user">
        <div class="col-md-12">
          <div class="profile">
            <div class="info">
              <div class="container">
                @if(isset(Auth::user()->image))
                  <img src="http://account.solverbd.com/{{ Auth::user()->image }}" alt="Avatar" class="image">
                @else
                   <img src="https://cdn1.iconfinder.com/data/icons/avatar-2-2/512/Salesman_1-512.png" alt="Avatar" class="image">
                @endif
                <div class="overlay">
                  <a href="#"  class="icon" title="image update" onclick="authenticationImage({{ Auth::user()->emp_id }})" data-toggle="modal" data-target="#image_update_modal" >
                    <i class="fa fa-edit"></i>
                  </a>
                </div>
                </div>
              <h4 class="text-capitalize">{{ Auth::user()->name }}</h4>
              <p>{{ Auth::user()->email }}</p>
            </div>
            <div class="cover-image"></div>
          </div>
        </div>


        <div class="col-md-3">
          <div class="tile p-0">
            <ul class="nav flex-column nav-tabs user-tabs">
              <li class="nav-item"><a class="nav-link active" href="#user-timeline" data-toggle="tab">Profile Information</a></li>
              <li class="nav-item"><a class="nav-link" href="#password-change" data-toggle="tab">Password Change</a></li>
            </ul>
          </div>
        </div>
        <div class="col-md-9">
          <div class="tab-content">
            <div class="tab-pane active" id="user-timeline">
              <div class="timeline-post">
                <div class="post-media"><a href="#"><img src="http://account.solverbd.com/{{ Auth::user()->image }}"></a>
                  <div class="content">
                    <h5><a href="#">{{ Auth::user()->name }}</a></h5>
                    <p class="text-muted"><small></small></p>
                  </div>
                </div>
                <div class="post-content">
                  {{-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,  quis tion ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p> --}}
                </div>
                {{-- <ul class="post-utility">
                  <li class="likes"><a href="#"><i class="fa fa-fw fa-lg fa-thumbs-o-up"></i>Like</a></li>
                  <li class="shares"><a href="#"><i class="fa fa-fw fa-lg fa-share"></i>Share</a></li>
                  <li class="comments"><i class="fa fa-fw fa-lg fa-comment-o"></i> 5 Comments</li>
                </ul> --}}
              </div>
              
            </div>
            <div class="tab-pane fade" id="password-change">
              <div class="tile user-settings">
                <h4 class="line-head">Password Change</h4>
                <form action="{{ route('profile.password_update',Auth::user()->emp_id) }}" method="post" id="password_change_form">
                  @csrf
                  <div class="row">
                    <div class="col-md-8 offset-2 mb-4">
                      <label>Old Password</label>
                      <input class="form-control" name="old_password" value="{{Request::old('old_password')}}" type="password" placeholder="old password">
                       @foreach($errors->get('old_password') as $massage)
                          <p class="text-danger font-weight-bold"><small>{{ $massage }}</small></p>
                      @endforeach
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-8 offset-2 mb-4">
                      <label>New Password</label>
                      <input class="form-control" name="new_password" id="new_password" value="{{Request::old('new_password')}}" type="password" placeholder="new password">
                       @foreach($errors->get('new_password') as $massage)
                          <p class="text-danger font-weight-bold"><small>{{ $massage }}</small></p>
                      @endforeach
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-8 offset-2 mb-4">
                      <label>Confirm Password</label>
                      <input class="form-control" name="confirm_password" type="password" placeholder="confirm password">
                       @foreach($errors->get('confirm_password') as $massage)
                            <p class="text-danger font-weight-bold"><small>{{ $massage }}</small></p>
                        @endforeach
                    </div>
                    <div class="clearfix"></div>
                  </div>
                  <div class="row mb-10">
                    <div class="col-md-8 offset-2">
                      <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i> Save</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>


          <!-- Modal -->
    <div class="modal fade" id="image_update_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Change Image</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
               <div class="col-md-6 offset-md-3">
                  <div id="upload-demo" style="max-width:100%; max-height:100%; margin:0 auto;"></div>
               </div>
               <div class="col-md-0">
                  <input type="hidden" id="id" value="">
                  <div id="preview-crop-image" style="background:#9d9d9d; max-width:100%; margin: 20px; max-height:100%;"></div>
               </div> 
            </div>
            <div class="row">
                  <div class="col-md-12">
                        <div class="form-group">
                           <label class="control-label">Upload Image</label>
                           <input class="form-control" type="file"  id="image">
                        </div>
                  </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary upload-image" style="margin-top:2%">Upload Image</button>
          </div>
        </div>
      </div>
    </div>
@endsection

@push('js')
<script type="text/javascript" src="{{ asset('/js/jquery.validate.js')}}"></script>
 <script src="{{ asset('/js/croppie.js')}}"></script>
  <script>

     function authenticationImage(id){
         var id = id;
         var hidden_id = $('#id').val(id);
      }

      /* Start Image Crope Code */
      $('#upload-demo').hide();
      $('#preview-crop-image').hide();

      $.ajaxSetup({

         headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

         }

      });

      var resize = $('#upload-demo').croppie({

         enableExif: true,

         enableOrientation: true,

         viewport: {

            width: 180,

            height: 180,

            type: 'squer'

         },
         boundary: {

            width: 250,

            height: 250
         }

      });
      $(document).on("change",function(){
         $('#upload-demo').fadeIn(1000);
      });


      $('#image').on('change', function() {

         var reader = new FileReader();

         reader.onload = function(e) {

            resize.croppie('bind', {

                  url: e.target.result

            }).then(function() {

                  console.log('jQuery bind complete');

            });

         }

         reader.readAsDataURL(this.files[0]);

      });

      $('.upload-image').on('click', function(ev) {

         resize.croppie('result', {

            type: 'canvas',

            size: 'viewport'

         }).then(function(img) {

            var id = $('#id').val();
            html = '<img src="' + img + '" />';

            $("#preview-crop-image").html(html);
            //console.log('ss');
            $.ajax({
                  type: "post",
                  url: "{{route('profile.user.image_update')}}",
                  data: {
                     "image": img,
                     "id": id,
                  },

                  success: function(response) {
                     if (response == 1) {
                        window.location.href = '{{ URL::to("profile")}}/'+id;
                     } else {
                        window.location.href = '{{ URL::to("profile")}}/'+id;
                        alert('Upload fail');
                     }
                  }
            });

         });

      });
      













    $(function() {


      $.validator.setDefaults({
        
        errorClass: 'help-block',
        highlight: function(element) {
          $(element)
            .closest('.form-control')
            .addClass('is-invalid');
        },
        unhighlight: function(element) {
          $(element)
            .closest('.form-control')
            .removeClass('is-invalid');
        },
      });

        $("#password_change_form").validate({
        rules: {
          old_password: {
            required: true
          },
          new_password: {
            required: true,
            minlength: 8,
          },
          confirm_password : {
            required : true,
            equalTo: "#new_password",
          }
        },
        messages: {
           old_password: {
            required: 'please give old password',
          },
          new_password: {
            required: 'please give new password',
            minlength: 'minimum given 8 word password',
          },
          confirm_password : {
            required : 'please re-type your password',
            equalTo: "password does not to match",
          }
        }
      });


    });

  </script>
  <script>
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
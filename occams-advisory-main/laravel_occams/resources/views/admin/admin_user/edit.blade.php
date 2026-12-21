@extends('layouts.admin_layout2')

@section('top_css')
    <style>
        .admin-edit-wrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .admin-form-grid {
            display: grid;
            gap: 16px;
            margin-top: 26px;
        }

        .admin-form-control {
            width: 100%;
            min-height: 56px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.045);
            color: #f3f7fb;
            padding: 0 18px;
            font-size: 16px;
        }

        .admin-form-label {
            color: #a7b7ca;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin: 0 0 8px;
        }
    </style>
@endsection

@section('content')
<div class="main_content_iner">
    <div class="container-fluid p-0">
        <div class="admin-edit-wrap">
            <div class="white_card card_height_100 mb_30">
                <div class="white_card_header">
                    <div class="box_header m-0">
                        <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                        <h4>Edit Admin User</h4>
                    </div>
                </div>
                <div class="white_card_body">
                    <div>
                        <h2 class="brand-section-title">Update Access Role</h2>
                        <p class="brand-section-subtitle">Adjust permission level for this admin account without changing the core identity fields.</p>
                    </div>

                    <form id="form" class="admin-form-grid">
                        @csrf
                        @method('PATCH')

                        <div>
                            <p class="admin-form-label">Full Name</p>
                            <input class="admin-form-control" type="text" value="{{$admin['name']}}" disabled>
                        </div>

                        <div>
                            <p class="admin-form-label">Role</p>
                            <select id="role" class="admin-form-control" name="role" required>
                                <option value="">Select role</option>
                                @foreach($roles as $role)
                                    <option value="{{$role['name']}}">{{$role['name']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <p class="admin-form-label">Email Address</p>
                            <input class="admin-form-control" type="text" value="{{$admin['email']}}" disabled>
                        </div>

                        <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 12px;">
                            <a href="{{ route('admin.admin-users.create') }}" class="brand-btn-outline">Close</a>
                            <button type="submit" class="brand-btn">Update Admin User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@push('bottom_script')
    <script>
        $('#role').val('{{$adminRole}}');

        $('#form').submit(function(event) {
            event.preventDefault();

            const form = $(this);
            const formData = new FormData(form[0]);

            $.ajax({
                type: 'POST',
                url: '{{route('admin.admin-users.update', $admin['id'] )}}',
                data: formData,
                processData: false,
                contentType: false,
                success: function() {
                    window.location.href = "{{route('admin.admin-users.create')}}";
                },
                error: function(error) {
                    if (error.status === 422) {
                        errorSwal(error.responseJSON.message || 'Validation failed.');
                    } else {
                        errorSwal('Something went wrong!');
                    }
                }
            });
        });
    </script>
@endpush

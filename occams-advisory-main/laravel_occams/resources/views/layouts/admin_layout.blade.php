<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>OCCAMS</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- Bootstrap 3.3.7 -->
        <link rel="stylesheet" href="{{asset('admin/bower_components/bootstrap/dist/css/bootstrap.min.css')}}">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{asset('admin/bower_components/font-awesome/css/font-awesome.min.css')}}">
        <!-- Ionicons -->
        <link rel="stylesheet" href="{{asset('admin/bower_components/Ionicons/css/ionicons.min.css')}}">
        <!-- Theme style -->
        <link rel="stylesheet" href="{{asset('admin/dist/css/AdminLTE.min.css')}}">
        <!-- AdminLTE Skins. Choose a skin from the css/skins
        folder instead of downloading all of them to reduce the load. -->
        <link rel="stylesheet" href="{{asset('admin/dist/css/skins/_all-skins.min.css')}}">
        
        @yield('top_css')
        <!-- Google Font -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <!-- Site wrapper -->
        <div class="wrapper">
            <header class="main-header">
                <!-- Logo -->
                <a href="{{url('/')}}" class="logo">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <span class="logo-mini">DD</span>
                    <!-- logo for regular state and mobile devices -->
                    <span class="logo-lg">OCCAMS</span>
                </a>
                <!-- Header Navbar: style can be found in header.less -->
                <nav class="navbar navbar-static-top">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </a>
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                            <li class="dropdown user user-menu">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                    <img src="{{asset('images/logo.jpg')}}" class="user-image" alt="User Image">
                                    <span class="hidden-xs">{{Auth::user()->name ?? "Admin"}}</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <!-- User image -->
                                    <li class="user-header">
                                        <img src="{{asset('images/logo.jpg')}}" class="img-circle" alt="User Image">
                                        <p>
                                            {{Auth::user()->name ?? "Admin"}}
                                            <small>{{Auth::user()->email ?? ""}}</small>
                                        </p>
                                    </li>
                                    <li class="user-footer">
                                        <div class="pull-left">
                                            <a href="" class="btn btn-default btn-flat">
                                                Change Password
                                            </a>
                                        </div>
                                        <div class="pull-right">
                                            {{-- <form method="post" action=""> --}}
                                            <form method="post" action="{{route('admin.logout')}}">
                                                @csrf
                                                <button class="btn btn-default btn-flat">Logout</button>
                                            </form>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                            
                        </ul>
                    </div>
                    {{-- <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                            <li>
                                <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                            </li>
                        </ul>
                    </div> --}}
                </nav>
            </header>
            <!-- =============================================== -->
            <!-- Left side column. contains the sidebar -->
            <aside class="main-sidebar">
                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar">
                    <!-- Sidebar user panel -->
                    <div class="user-panel">
                        <div class="pull-left image">
                            <img src="{{asset('images/logo.jpg')}}" class="img-circle" alt="User Image">
                        </div>
                        <div class="pull-left info">
                            <p>{{ Auth::user()->name ?? "Admin" }}</p>
                            <a href="#"><i class="fa fa-circle text-success"></i> Welcome</a>
                        </div>
                    </div>
                    
                    <!-- sidebar menu: : style can be found in sidebar.less -->
                    <ul class="sidebar-menu" data-widget="tree">
                        <li class="header">Main Navigation</li>
                        {{-- <li>
                            <a href="{{url('admin/future-chart')}}">
                                <i class="fa fa-circle-o text-aqua"></i> <span>Dashboard</span>
                            </a>
                        </li> --}}
                        <li style="height: auto;">
                            <a href="{{route('admin.users.index')}}">
                                <i class="fa fa-circle-o text-aqua"></i> <span>Users</span>
                            </a>
                        </li>
                        <li class="treeview" style="height: auto;">
                            <a href="#">
                                <i class="fa fa-circle-o text-aqua"></i> <span>Podcast</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu" style="display: none;">
                                <li><a href="{{route('admin.podcast-categories.index')}}"><i class="fa fa-circle-o"></i> Category</a></li>
                                <li><a href="{{route('admin.podcasts.create')}}"><i class="fa fa-circle-o"></i> Add New</a></li>
                                <li><a href="{{route('admin.podcasts.index')}}"><i class="fa fa-circle-o"></i> View All</a></li>
                            </ul>
                        </li>

                        <li class="treeview" style="height: auto;">
                            <a href="#">
                                <i class="fa fa-circle-o text-aqua"></i> <span>Insight</span>
                                <span class="pull-right-container">
                                    <i class="fa fa-angle-left pull-right"></i>
                                </span>
                            </a>
                            <ul class="treeview-menu" style="display: none;">
                                <li><a href="{{route('admin.insights.index')}}"><i class="fa fa-circle-o"></i> View All</a></li>
                                <li><a href="{{route('admin.insights.create')}}"><i class="fa fa-circle-o"></i> Add New</a></li>
                            </ul>
                        </li>
                        
                    </ul>
                </section>
                <!-- /.sidebar -->
            </aside>
            <!-- =============================================== -->
            <!-- Content Wrapper. Contains page content -->
            @yield('body')
            <!-- /.content-wrapper -->
            <footer class="main-footer">
                {{-- <div class="pull-right hidden-xs">
                    <b>Version</b> 2.4.18
                </div> --}}
                <strong>Copyright &copy; {{date('Y')}}. All rights
                reserved.</strong> 
            </footer>
            
        </div>
<!-- ./wrapper -->
<!-- jQuery 3 -->
<script src="{{asset('admin/bower_components/jquery/dist/jquery.min.js')}}"></script>
<!-- Bootstrap 3.3.7 -->
<script src="{{asset('admin/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script>
<!-- SlimScroll -->
{{-- <script src="{{asset('admin/bower_components/jquery-slimscroll/jquery.slimscroll.min.js')}}"></script> --}}
<!-- FastClick -->
{{-- <script src="{{asset('admin/bower_components/fastclick/lib/fastclick.js')}}"></script> --}}
<!-- AdminLTE App -->
<script src="{{asset('admin/dist/js/adminlte.min.js')}}"></script>
<script src="{{asset('js/sweetalert2.all.min.js')}}"></script>
<!-- AdminLTE for demo purposes -->
{{-- <script src="{{asset('admin/dist/js/demo.js')}}"></script> --}}

<script src="{{asset('js/vue_3.3.4.global.js')}}"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

/*$(document).ready(function () {
    $('.sidebar-menu').tree()
})*/

function successSwal(msg){
    Swal.fire('Success!',msg,'success')
}

function errorSwal(msg){
    Swal.fire('Error!',msg,'error')
}

</script>

@if(session('success'))
<script>
    Swal.fire(
        'Success!',
        '{{session('success')}}',
        'success'
    )
</script>
@endif

@stack('bottom_script')

</body>
</html>

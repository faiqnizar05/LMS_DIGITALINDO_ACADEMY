<!doctype html>
<html lang="en">

<head>
    @include('backend.section.link')

    <title>LMS - Instructor Dashboard</title>
</head>

<body>
    <title>LMS - Instructor Dashboard</title>
    <!--wrapper-->
    <div class="wrapper">
        <!--sidebar wrapper -->
        @include('backend.instructor.sidebar')
        <!--end sidebar wrapper -->
        <!--start header -->
		@include('backend.instructor.header')
        <!--end header -->
        <!--start page wrapper -->
        <div class="page-wrapper">
			@yield('content')
        </div>
        <!--end page wrapper -->
      
    </div>
    <!--end wrapper-->
	@include('backend.section.footer')

    <!-- search modal -->
   
    <!--end switcher-->
    <!-- Bootstrap JS -->
   
   @include('backend.section.script')
</body>

</html>

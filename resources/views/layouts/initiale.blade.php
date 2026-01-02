<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projet</title>
    @include('partials.style')
    
</head>
<body>
       <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->
	
	<!--**********************************
        Main wrapper start
    ***********************************-->
<div id="main-wrapper">
		<!--**********************************
	Nav header start
***********************************-->
    <div class="nav-header">
	<a href="#" class="brand-logo ">
		<h1 class="text-white border border-2 rounded-pill bg-info shadown ">AB</h1>
	</a>
	<div class="nav-control">
		<div class="hamburger">
			<span class="line bg-white"></span><span class="line bg-white"></span><span class="line bg-white"></span>
		</div>
	</div>
  </div>
<!--**********************************
	Nav header end
***********************************-->
    @include('partials.nav-header')
    @include('partials.sidebar')
    <div class="content-body">
    <div class="container-fluid">
        @yield('contenu')
    </div>
    </div>
   @include('partials.footer')
</div>
  @include('partials.script')
</body>
</html>
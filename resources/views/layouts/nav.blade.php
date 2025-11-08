<html> 
    <head> 
        <title> Learn laravel  @yield('title') </title>
    </head>
    <body>
        @section('sidebar')
            @parent
        @show
        @yield('content')

        <div> 
            Mohamed
            
        </div>
    </body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <style>
    .new{
        color:rgb(0, 102, 255);
      
    }
    .btn1{
        border:none;
        cursor: pointer;
             font-size:large;
        background: transparent;
    }
  </style>
</head>
<body>
   <div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <h1 class="text-center mt-4">Fetch All Data</h1>
            <form action="{{ route('search') }}" method="get">
                <input  type="search" placeholder="search...." name="search">
                <button class="btn1"><i class="fa-solid fa-magnifying-glass new"></i></button>
            </form>
            <table class="table mt-4 border">
                <tr class="text-center">
                    <th class="border">Id</th>
                    <th class="border">Name</th>
                    <th class="border">Mail</th>
                    <th class="border">Password</th>
                    <th class="border">Action</th>
                </tr>

           @foreach ($user as $user)
               <tr class="text-center">
                <td class="border">{{ $user->id }}</td>
                <td class="border">{{ $user->name }}</td>
                <td class="border">{{ $user->mail }}</td>
                <td class="border">{{ $user->password }}</td>
                <td class="border">
                    <a href="{{ '/edit'.$user->id }}"><i class="fa-solid fa-pen-to-square text-success"></i></a>
                   <a href="{{ '/delete'.$user->id }}"> <i class="fa-solid fa-ban text-danger"></i></td></a>
               </tr>
           @endforeach

            </table>
        </div>
        <div class="col-md-3"></div>
    </div>
   </div>



   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
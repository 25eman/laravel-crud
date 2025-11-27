<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
     {{-- <a href="{{route('data')}}">data</a>
    <h1>all data</h1>

    @foreach($data as $name)
    <li>{{$name}}</li>
    @endforeach

    <hr> --}}
<div class="container">
    <div class="row text-center offset-3 mt-3">
        <div class="col-md-6">
            <h1 class="mt-4">Form</h1>
            <form action="{{route('Submit') }}" method="post">
    @csrf
    <input type="text" placeholder="enter name" name="name" class="form-control mt-3" value="{{old('name')}}">
    @error('name')
        <p class="text-danger">{{$message }}</p>
    @enderror
    <input type="text" placeholder="enter mail" name="mail" class="form-control mt-4" value="{{old('mail')}}">
        @error('mail')
        <p  class="text-danger">{{$message }}</p>
    @enderror
    <input type="text" placeholder="enter password" name="pass" class="form-control mt-4" 
    value="{{old('pass')}}">
        @error('pass')
        <p class="text-danger">{{$message }}</p>
    @enderror
       <button class="btn btn-info mt-4">Submit</button>
    
</form>
        </div>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
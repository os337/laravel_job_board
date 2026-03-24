<div>
   <h1>my name is:{{$name}}</h1>
   <p></p>
   @foreach ($jobs as $job)
   <div>{{$job['title']}}:{{$job['selery']}}</div>
   @endforeach
    <!-- Always remember that you are absolutely unique. Just like everyone else. - Margaret Mead -->
</div>


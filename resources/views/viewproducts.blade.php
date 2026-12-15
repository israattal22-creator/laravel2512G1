<h1> view products</h1>

@foreach ($prod as $item )

<p>{{$item['prodname']}}</p>
<p>{{$item['prodprice']}}</p>
<p>{{$item['proddesc']}}</p>

    
@endforeach
<hr>
<p>{{$prod[2]['prodname']}}</p>
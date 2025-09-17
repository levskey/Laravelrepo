@foreach ($planets as $planeet)
    <li>{{$planeet['name']}} - {{$planeet['description']}}</li>
@endforeach


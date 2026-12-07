@extends('layouts.app')
@section('title','Órarend | FALRA!')
@section('content')
<section class="heading"><p class="eyebrow">HETI PROGRAM</p><h1>Órarend</h1><p class="lead">A foglalkozásokhoz kérjük, előre foglalj helyet.</p></section><section class="schedule"><div class="schedule-row schedule-head"><span>NAP</span><span>PROGRAM</span><span>IDŐPONT</span><span>SZINT</span></div>@foreach([['Hétfő','Boulder technika','18:00–19:30','Kezdő'],['Kedd','Erősítés mászóknak','19:00–20:00','Minden szint'],['Szerda','Első fogás','17:30–19:00','Kezdő'],['Csütörtök','Köteles klub','18:30–20:00','Haladó'],['Péntek','Közösségi mászás','19:00–22:00','Minden szint']] as [$day,$program,$time,$level])<div class="schedule-row"><b>{{$day}}</b><span>{{$program}}</span><span>{{$time}}</span><span>{{$level}}</span></div>@endforeach</section><section class="cta"><h2>Foglalnál egy helyet?</h2><a href="{{route('home')}}#foglalas" class="button">Foglalás</a></section>
@endsection

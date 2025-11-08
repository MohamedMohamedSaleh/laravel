@extends('layouts.nav')

@section('title', 'Test Nav')

@section('content')
    <h1>Test Nav</h1>
    <p>Test Nav</p>
@endsection

@section('scripts')
    @parent
   <?php echo "<br>"; ?>
   moo
@show
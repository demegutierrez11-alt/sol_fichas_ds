@extends('layouts.appdeme')

<div style="background-color: #838d8d; text-align: center;">
    <div style="height: 70px; background-color: #020202;"></div>
    <div style="height: 50px; background-color: #ee0808;"></div>
    <div style="height: 70px; background-color: #f8ce12;"></div>
@section('title')
    Nosotros
@endsection

@section('encabezado')
    <center>
    Acerca de nosostros
    </center>
@endsection

@section('contenido')
    <center>
    Demetrio Gutierrez Mojica
    </center>
<h4>Deja tu Comentario</h4>
    <form action="/comentarios" method="POST">
        @csrf
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <label for="comentario">Comentario:</label><br>
        <textarea id="comentario" name="comentario" rows="4" cols="50" required></textarea><br><br>

        <input type="submit" value="Enviar">
    </form>
</div> 
</div>
@endsection 

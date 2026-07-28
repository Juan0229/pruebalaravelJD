<h2>Clientes con Paquetes</h2>
<table border="1" cellpadding="5">
<tr><th>Cliente</th><th>Celular</th><th>Direccion</th><th>Paquete</th></tr>
@foreach($clients as $c)
    @foreach($c->packages as $p)
    <tr>
        <td>{{ $c->name }}</td>
        <td>{{ $c->celular }}</td>
        <td>{{ $c->direccion }}</td>
        <td>{{ $p->descripcion }}</td>
    </tr>
    @endforeach
@endforeach
</table>
<a href="/">Volver</a>

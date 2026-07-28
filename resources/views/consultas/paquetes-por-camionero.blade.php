<h2>Paquetes por Camionero</h2>
<table border="1" cellpadding="5">
<tr><th>Camionero</th><th>Celular</th><th>Paquete</th><th>Provincia</th></tr>
@foreach($truckers as $t)
    @foreach($t->packages as $p)
    <tr>
        <td>{{ $t->Nombre }}</td>
        <td>{{ $t->Celular }}</td>
        <td>{{ $p->descripcion }}</td>
        <td>{{ $p->province->name }}</td>
    </tr>
    @endforeach
@endforeach
</table>
<a href="/">Volver</a>

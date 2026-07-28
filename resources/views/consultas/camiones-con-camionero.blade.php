<h2>Camiones con Camionero</h2>
<table border="1" cellpadding="5">
<tr><th>Placa</th><th>Modelo</th><th>Camionero</th><th>Celular</th></tr>
@foreach($trucks as $t)
<tr>
    <td>{{ $t->placa }}</td>
    <td>{{ $t->modelo }}</td>
    <td>{{ $t->trucker->Nombre ?? 'Sin asignar' }}</td>
    <td>{{ $t->trucker->Celular ?? '-' }}</td>
</tr>
@endforeach
</table>
<a href="/">Volver</a>

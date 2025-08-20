@extends('adminlte::page')

@section('content_header')
    <h1><b>Productos / Listado de Productos</b></h1>
    <hr>

@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title">Datos Registrados</h3>
                <div class="card-tools">
                  <a href="{{url("/admin/prodcutos/create")}}" class="btn btn-primary"><i class="fa fa-plus"> </i> Crear nuevo producto</a>
                </div>
                 <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body" style="display: block;">
                <table class="table table-striped table-bordered table-hover table-sm">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col" style="text-align: center">Nro</th>
                            <th scope="col">Codigo</th>
                            <th scope="col">Nombre del producto</th>
                            <th scope="col">Descripcion</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Precio de Compra</th>
                            <th scope="col">Precio de Venta</th>
                            <th scope="col"style="text-align: center">Acciones</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                    <?php $contador = 1; ?>
                        @foreach ($productos as $producto)
                            <tr>
                                <td style="text-align: center">{{$contador++}}</td>
                                <td>{{$producto->codigo}}</td>
                                <td>{{$producto->nombre}}</td>
                                <td>{{$producto->nombre}}</td>
                                <td style="text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{url('/admin/productos',$producto->id)}}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                        <a href="{{url('/admin/productos/'.$producto->id.'/edit')}}" class="btn btn-success btn-sm"><i class="fas fa-pencil"></i></a>
                                        <form action="{{url('/admin/productos',$producto->id)}}" method="post" 
                                            onclick="preguntar{{$producto->id}}(event)" id="miFormulario{{$producto->id}}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 0px 3px 3px 0px"><i class="fas fa-trash"></i></button>
                                        </form>
                                        <script>
                                            function preguntar{{$usuario->id}}(event) {
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: "Desea eliminar este registro",
                                                    text: '',
                                                    icon: 'question',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Eliminar',
                                                    confirmButtonColor:'#a5161d',
                                                    denyButtonText: `Cancelar`,
                                                    denyButtonColor:'#270a0a',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        var form = $('#miFormulario{{$producto->id}}');
                                                            form submit();
                                                            }
                                                });
                                            }
                                        </script>
                                    </div>
                                </td>
                            </tr>    
                            
                        @endforeach

                    </tbody>
                </table>

              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
    </div>
    
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')

@stop
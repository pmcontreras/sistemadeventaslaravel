@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1><b>Categoria / Modificar datos de la categoria</b></h1>
    <hr>

@stop

@section('content')
    <div class="row">
        <div class="col-md-9">
            <div class="card card-outline card-success">
              <div class="card-header">
                <h3 class="card-title">Ingrese los datos</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body" style="display: block;">
                <form action="{{url('/admin/categorias',$categoria->id)}}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nombre">Nombre de la categoria</label>
                                <input type="text" class="form-control" value="{{$categoria->nombre}}" name="nombre" required>
                                @error('nombre')
                                    <small style="color: red;">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="descripcion">Descripcion</label>
                                <input type="descripcion" class="form-control" value="{{$categoria->descripcion}}" name="descripcion" required>
                                @error('descripcion')
                                    <small style="color: red;">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{url('/admin/categorias')}}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Modificar</button>
                            </div>
                        </div>
                    </div>
                </form>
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
<script>
    
</script>
    
@stop
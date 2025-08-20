@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1><b>Categorias / Categorias registrados</b></h1>
    <hr>

@stop

@section('content')
    <div class="row">
        <div class="col-md-10">
            <div class="card card-outline card-info">
              <div class="card-header">
                <h3 class="card-title">Datos registrados</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body" style="display: block;">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="nombre">Nombre de la categoria</label>
                                <p>{{$categoria->nombre}}</p>

                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="descripcion">Descripcion</label>
                               <p>{{$categoria->descripcion}}</p>
                            </div>
                        </div>
                
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="fechayhora">Fecha y hora de Registo</label>
                                <p>{{$categoria->created_at}}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{url('/admin/categorias')}}" class="btn btn-secondary">Volver</a>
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
@extends('adminlte::master')

@php
    $authType = $authType ?? 'login';
    $dashboardUrl = View::getSection('dashboard_url') ?? config('adminlte.dashboard_url', 'home');

    if (config('adminlte.use_route_url', false)) {
        $dashboardUrl = $dashboardUrl ? route($dashboardUrl) : '';
    } else {
        $dashboardUrl = $dashboardUrl ? url($dashboardUrl) : '';
    }

    $bodyClasses = "{$authType}-page";

    if (! empty(config('adminlte.layout_dark_mode', null))) {
        $bodyClasses .= ' dark-mode';
    }
@endphp

@section('adminlte_css')
    @stack('css')
    @yield('css')
@stop

@section('classes_body'){{ $bodyClasses }}@stop

@section('body')
    <div class="container">
        <br>
        <center>
            <img src="{{ asset('/images/logo.jpg') }}" width="200px">
        </center>
            <br>

    <div class="row">
        <div class="col-md-12">
                {{-- Card Box --}}
            <div class="card {{ config('adminlte.classes_auth_card', 'card-outline card-primary') }}">

            {{-- Card Header --}}
           
                <div class="card-header {{ config('adminlte.classes_auth_header', '') }}">
                    <h3 class="card-title float-none text-center">
                        <b>Registro de una nueva Empresa</b>
                    </h3>
                </div>
           

            {{-- Card Body --}}
            <div class="card-body {{ $authType }}-card-body {{ config('adminlte.classes_auth_body', '') }}">
                <form action="{{url('/crear-empresa/create')}}" method="post" enctype="multipart/form-data" >
                    @csrf
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="logo">Logo</label>
                                <input type="file" id="file" name="logo" accept=".jpg, .jpeg, .png" class="form-control" required>
                                @error('logo')
                                        <small style="color: red;" >{{$message}}</small>
                                @enderror
                                <br>
                                <center><output id="list"></output></center>
                                <script>
                                            function archivo(evt){
                                               var files = evt.target.files; //file List objet
                                               //Obtenemos la imagen del campo "file"
                                               for(var i = 0, f; f = files[i]; i++ ){
                                                  //solo admitimos imagenes
                                                  if(!f.type.match('image.*')){
                                                    continue;
                                                  }
                                                  var reader = new FileReader();
                                                  reader.onload = (function (theFile){
                                                    return function (e) {
                                                        //insertamos la imagen
                                                        document.getElementById("list").innerHTML = ['<img class="thumb thumbail" src="',e.target.result,'" widtch="70%" title="',escape(theFile.name),'"/>'].join('');
                                                    };
                                                  })(f);
                                                  reader.readAsDataURL(f);

                                               }

                                            }
                                            document.getElementById('file').addEventListener('change', archivo, false);
                                       </script>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="pais">Pais</label>
                                        <select name="pais" id="select_pais" class="form-control">
                                            @foreach ($paises as $paise)
                                                 <option value="{{$paise->id}}">{{$paise->name}}</option>
                                            @endforeach
                                        </select>
                                         
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="departamento">Departamento/Provicia/Region</label>
                                        <div id="respuesta_pais">
                                         </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="ciudad">Ciudad</label>
                                        <div id="respuesta_estado">
                                         </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="nombre_empresa">Nombre de la Empresa</label>
                                        <input type="text" value="{{old('nombre_empresa')}}" name="nombre_empresa" class="form-control" required>
                                        @error('nombre_empresa')
                                            <small style="color: red;" >{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tipo_empresa">Tipo de la Empresa</label>
                                        <input type="text" value="{{old('tipo_empresa')}}" name="tipo_empresa" class="form-control" required>
                                        @error('tipo_empresa')
                                            <small style="color: red;" >{{$message}}</small>
                                         @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="nit">NIT</label>
                                         <input type="text" value="{{old('nit')}}"name="nit" class="form-control" required>
                                         @error('nit')
                                            <small style="color: red;" >{{$message}}</small>
                                         @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="moneda">Moneda</label>
                                        <select name="moneda" id="" class="form-control" required>
                                            @foreach($monedas as $moneda)
                                                <option value="{{$moneda->id}}">{{$moneda->symbol}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="nombre_impuesto">Nombre del Impuestos</label>
                                        <input type="text" value="{{old('nombre_impuesto')}}" name="nombre_impuesto" class="form-control" required>
                                        @error('nombre_impuesto')
                                            <small style="color: red;" >{{$message}}</small>
                                         @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="cantidad_impuesto">Cant. Impuesto</label>
                                         <input type="number" value="{{old('cantidad_impuesto')}}" name="cantidad_impuesto" class="form-control" required>
                                         @error('cantidad_impuesto')
                                            <small style="color: red;" >{{$message}}</small>
                                         @enderror
                                    </div>
                                </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="telefono">Telefonos de la Empresa</label>
                                        <input type="text" value="{{old('telefono')}}" name="telefono" class="form-control">
                                    </div>
                                </div>
                                 <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="correo">Correo de la Empresa</label>
                                        <input type="email" value="{{old('correo')}}" name="correo" class="form-control" required>
                                        @error('correo')
                                            <small style="color: red;" >{{$message}}</small>
                                         @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <label for="direccion">Direccion</label>
                                        <input type="address" value="{{old('direccion')}}" name="direccion" class="form-control" required>
                                        @error('direccion')
                                            <small style="color: red;" >{{$message}}</small>
                                         @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="codigo_postal">Codigo Postal</label>
                                         <select name="codigo_postal" id="" class="form-control">
                                            @foreach ($paises as $paise)
                                                 <option value="{{$paise->phone_code}}">{{$paise->phone_code}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-lg btn-primary btn-block">Crear empresa</button>

                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Card Footer --}}
            @hasSection('auth_footer')
                <div class="card-footer {{ config('adminlte.classes_auth_footer', '') }}">
                    @yield('auth_footer')
                </div>
            @endif

            </div>
        
        </div>
    </div>

    </div>
@stop

@section('adminlte_js')
    @stack('js')
    @yield('js')

     <script>
         $('#select_pais').on('change', function()
            {
                var id_pais = $('#select_pais').val();
                //alert(pais);
                if(id_pais)
                    {
                        $.ajax({
                            url:"{{url('/crear-empresa/pais/')}}"+'/'+id_pais,
                            type: "GET",
                            success: function(data)
                             {
                                $('#respuesta_pais').html(data);
                             }
                         })
                    }
                else
                {
                    alert('Debe Seleccionar un Pais')
                }
                
            }
        );
    </script>

     <script>
         $(document).on('change','#select_estado', function()
            {
                var id_estado = $(this).val();
                 if(id_estado)
                    {
                        $.ajax({
                            url:"{{url('/crear-empresa/estado/')}}"+'/'+id_estado,
                            type: "GET",
                            success: function(data)
                             {
                                $('#respuesta_estado').html(data);
                             }
                         })
                    }
                else
                {
                    alert('Debe Seleccionar un Pais')
                }
              
            }
        );
    </script>
@stop

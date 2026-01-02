@extends('userlayout')

@section('content')
<!-- Page content -->
<div class="container-fluid mt--6">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-md-6">
        <div class="card bg-dark">
          <div class="card-header header-elements-inline">
            <h3 class="mb-0 text-white">Alterar senha</h3>
          </div>
          <div class="card-body">
            <form action="{{route('change.password')}}" method="post">
            @csrf
                <div class="form-group row">
                  <label class="col-form-label col-lg-3 text-white">Antiga</label>
                  <div class="col-lg-9">
                    <input type="password" name="current_password" class="form-control bg-dark text-white" required>
                    @if ($errors->has('current_password'))
                        <span class="error form-error-msg ">
                            {{ $errors->first('current_password') }}
                        </span>
                    @endif
                  </div>
                </div>
              <div class="form-group row">
                  <label class="col-form-label col-lg-3 text-white">Nova</label>
                  <div class="col-lg-9">
                    <input type="password" name="password" class="form-control bg-dark text-white" required>
                    @if ($errors->has('password'))
                        <span class="error form-error-msg ">
                          {{ $errors->first('password') }}
                        </span>
                    @endif
                  </div>
                </div>  
              <div class="form-group row">
                  <label class="col-form-label col-lg-3 text-white">Confirmar</label>
                  <div class="col-lg-9">
                    <input type="password" name="password_confirmation" class="form-control bg-dark text-white" required>
                    @if ($errors->has('password_confirmation'))
                        <span class="error form-error-msg ">
                            {{ $errors->first('password_confirmation') }}
                        </span>
                    @endif
                  </div>
                </div>                
              <div class="text-right">
                <button type="submit" class="btn btn-neutral">Enviar</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <!-- Basic layout-->
        <div class="card bg-dark">
          <div class="card-header header-elements-inline">
            <h3 class="mb-0 text-white">Alterar PIN <span>(O PIN padrão no registro é <span class="">0000</span></span>)</h3>
          </div>

          <div class="card-body">
            <form action="{{route('change.pin')}}" method="post">          
              @csrf
                <div class="form-group row">
                  <label class="col-form-label col-lg-3 text-white">Antiga</label>
                  <div class="col-lg-9">
                    <input type="password" name="current_pin" class="form-control bg-dark text-white" required>
                    @if ($errors->has('current_pin'))
                        <span class="error form-error-msg ">
                            {{ $errors->first('current_pin') }}
                        </span>
                    @endif
                  </div>
                </div>
              <div class="form-group row">
                  <label class="col-form-label col-lg-3 text-white">Nova</label>
                  <div class="col-lg-9">
                    <input type="password" name="pin" class="form-control bg-dark text-white" required>
                    @if ($errors->has('pin'))
                        <span class="error form-error-msg ">
                            {{ $errors->first('pin') }}
                        </span>
                    @endif
                  </div>
                </div>  
              <div class="form-group row">
                  <label class="col-form-label col-lg-3 text-white">Confirmar</label>
                  <div class="col-lg-9">
                    <input type="password" name="pin_confirmation" class="form-control bg-dark text-white" required>
                    @if ($errors->has('pin_confirmation'))
                        <span class="error form-error-msg ">
                            {{ $errors->first('pin_confirmation') }}
                        </span>
                    @endif
                  </div>
                </div>                
              <div class="text-right">
                <button type="submit" class="btn btn-neutral">Enviar</button>
              </div>
            </form>
          </div>
        </div>
        <!-- /basic layout -->
      </div>
    </div>

@stop

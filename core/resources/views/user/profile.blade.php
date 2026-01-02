@extends('userlayout')

@section('content')
<!-- Page content -->
<div class="container-fluid mt--6">
  <div class="content-wrapper">
<div class="row">
    <div class="col-md-8">
    <div class="card" id="edit">
        <div class="card-header header-elements-inline">
           <h3 class="mb-0">Atualizar informações da conta</h3>
        </div>
        <div class="card-body">
          <form action="{{url('user/account')}}" method="post">
          @csrf
             <div class="form-group row">
                <label class="col-form-label col-lg-2">Nome:</label>
                <div class="col-lg-10">
                  <input type="text" name="name" class="form-control" value="{{$user->name}}">
                </div>
              </div>  
             <div class="form-group row">
                <label class="col-form-label col-lg-2">Celular:</label>
                <div class="col-lg-10">
                  <input type="text" name="phone" class="form-control" value="{{$user->phone}}">
                </div>
              </div>            
              <div class="form-group row">
                <label class="col-form-label col-lg-2">País:</label>
                <div class="col-lg-10">
                  <input type="text" name="country" class="form-control" value="{{$user->country}}">
                </div>
              </div>             
              <div class="form-group row">
                <label class="col-form-label col-lg-2">Cidade:</label>
                <div class="col-lg-10">
                  <input type="text" name="city" class="form-control" value="{{$user->city}}">
                </div>
              </div>              
              <div class="form-group row">
                <label class="col-form-label col-lg-2">CEP:</label>
                <div class="col-lg-10">
                  <input type="text" name="zip_code" class="form-control" value="{{$user->zip_code}}">
                </div>
              </div>   
              <div class="form-group row">
                <label class="col-form-label col-lg-2">Endereço:</label>
                <div class="col-lg-10">
                  <input type="text" name="address" class="form-control" value="{{$user->address}}">
                </div>
              </div>                 
            <div class="text-right">
              <button type="submit" class="btn btn-neutral">Atualizar<i class="icon-paperplane ml-2"></i></button>
            </div>
          </form>
        </div>
      </div>
    </div>
     <div class="col-md-4">
      @if($set->kyc)
          <div class="card" id="kyc">
            <div class="card-body">
              <h3 class="card-title mb-3">Verificação KYC</h3>
              <p class="card-text mb-4">Envie um documento de identidade, por exemplo, carteira de motorista, título de eleitor, passaporte internacional, RG.</p>
              <span class="badge badge-pill badge-primary">
              @if($user->kyc_status==0)
                Não verificado
              @else
                Verificado
              @endif
              </span>
              <br><br> 
              @if(empty($user->kyc_link))
                  <form method="post" action="{{url('user/kyc')}}" enctype="multipart/form-data">
                  @csrf
                    <div class="row">
                      <div class="col-lg-8">
                        <div class="custom-file">
                          <input type="file" class="custom-file-input" id="customFileLang1" name="image" lang="en">
                          <label class="custom-file-label" for="customFileLang1">Selecionar documento</label>
                        </div>
                        <span class="form-text text-white">Formatos aceitos: png, jpg.</span>
                      </div>
                      <div class="col-lg-2">
                        <input type="submit" class="btn btn-neutral" value="Enviar">
                      </div>
                    </div>
                  </form>
              @endif
            </div>
          </div>
      @endif
      <div class="card">
        <div class="card-header header-elements-inline">
           <h3 class="mb-0">Alterar foto da conta</h3>
        </div>

        <div class="card-body">
          <form action="{{url('user/avatar')}}" enctype="multipart/form-data" method="post">
          @csrf
              <div class="form-group">
                <div class="custom-file">
                  <input type="file" class="custom-file-input" id="customFileLang" name="image" accept="image/*">
                  <label class="custom-file-label" for="customFileLang">Selecionar foto</label>
                </div>
                <input type="hidden" name="MAX_FILE_SIZE" value="1000000"> 
                <span class="form-text text-muted">Formatos aceitos:png, jpg.</span>
              </div>              
            <div class="text-right">
              <button type="submit" class="btn btn-neutral">Enviar<i class="icon-paperplane ml-2"></i></button>
            </div>
          </form>
        </div>
      </div>

      </div>
    </div>
</div> 
@stop
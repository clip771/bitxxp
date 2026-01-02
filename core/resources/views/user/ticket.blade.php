@extends('userlayout')

@section('content')
<div class="container-fluid mt--6">
  <div class="content-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <div class="card bg-dark">
        <div class="card-body">
          <div class="">
          <h3 class="text-yellow">Suporte ao cliente</h3>
          <a data-toggle="modal" data-target="#modal-formx" href="" class="btn btn-sm btn-neutral"><i class="fa fa-arrow-right"></i> Criar solicitação</a>
          </div>
        </div>
      </div>
    </div>
  </div>
    <div class="row">
      <div class="col-md-12">
        <div class="modal fade" id="modal-formx" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
          <div class="modal-dialog modal- modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-body p-0">
                <div class="card bg-white border-0 mb-0">
                  <div class="card-body px-lg-5 py-lg-5">
                    <form action="{{route('submit-ticket')}}" method="post">
                      @csrf
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2">Assunto</label>
                        <div class="col-lg-10">
                          <div class="input-group input-group-merge">
                            <input type="text" name="subject" maxlength="10" class="form-control" required="">
                          </div>
                        </div>
                      </div> 
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2">Prioridade</label>
                        <div class="col-lg-10">
                        <select class="form-control select" name="category" data-dropdown-css-class="bg-slate-800" data-fouc required>
                          <option  value="Low">Baixa</option>
                          <option  value="Medium">Média</option> 
                          <option  value="High">Alta</option>  
                        </select>
                      </div>
                      </div> 
                      <div class="form-group row">
                        <label class="col-form-label col-lg-2">Detalhes</label>
                        <div class="col-lg-10">
                          <textarea name="details" class="form-control" rows="4" required></textarea>
                        </div>
                      </div>                
                      <div class="text-right">
                        <button type="submit" class="btn btn-primary">Enviar</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> 
      </div>
    </div>  
    <div class="row">
      @foreach($ticket as $k=>$val)
        <div class="col-md-6">
            <div class="card bg-dark">
              <!-- Card body -->
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-8">
                    <!-- Title -->
                    <h5 class="h3 mb-0 text-yellow">#{{$val->ticket_id}}</h5>
                  </div>
                  <div class="col-4 text-right">
                    <a href="{{url('/')}}/user/reply-ticket/{{$val->id}}" class="btn btn-sm btn-neutral">Responder</a>
                    <a href="{{url('/')}}/user/ticket/delete/{{$val->id}}" class="btn btn-sm btn-danger">Deletar</a>
                  </div>
                </div>
                <div class="row align-items-center">
                  <div class="col">
                    <p class="text-sm text-white mb-0">Assunto: {{$val->subject}}</p>
                    <p class="text-sm text-white mb-0">Prioridade: {{$val->priority}}</p>
                    <p class="text-sm text-white mb-0">Criado: {{date("Y/m/d h:i:A", strtotime($val->created_at))}}</p>
                    <p class="text-sm text-white mb-0">Atualizado: {{date("Y/m/d h:i:A", strtotime($val->updated_at))}}</p>
                    @if($val->status==0)
                        <span class="badge badge-info">Aberto</span>
                    @elseif($val->status==1)
                        <span class="badge badge-danger">Fechado</span>                                        
                    @elseif($val->status==2)
                        <span class="badge badge-success">Resolvido</span> 
                    @endif
                  </div>
                </div>
              </div>
            </div>
        </div>
      @endforeach
    </div>
@stop
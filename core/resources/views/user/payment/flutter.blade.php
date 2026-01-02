@extends('userlayout')
@section('content')
<div class="container-fluid mt--6">
    <div class="content-wrapper">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card bg-gradient-default text-center p-4">
                    <div class="card-body">

                        <!-- Mensagem explicativa -->
                        <h4 class="text-white mb-3">Envie seu comprovante para aprovação mais rápida</h4>
                        <p class="text-white mb-4">
                            Para acelerar a liberação do pagamento, envie o PDF gerado na página anterior para um de nossos atendentes via WhatsApp ou Telegram.
                        </p>

                        <!-- Botões grandes de WhatsApp e Telegram -->
                        <div class="d-flex justify-content-center mb-4 gap-3">
                            <!-- WhatsApp -->
                            <a href="https://wa.me/SEUNUMERO" target="_blank" class="btn btn-success btn-lg d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 2.5rem; border-radius: 15px;">
                                <i class="fab fa-whatsapp"></i>
                            </a>

                            <!-- Telegram -->
                            <a href="https://t.me/SEUUSUARIO" target="_blank" class="btn btn-primary btn-lg d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 2.5rem; border-radius: 15px;">
                                <i class="fab fa-telegram-plane"></i>
                            </a>
                        </div>

                        <!-- Botão Continuar -->
                        <div class="mt-3">
                            <a href="{{ url('/user/fund') }}" class="btn btn-primary btn-lg">Confirmar</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div> 
</div>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-p0GZSkvZrIbS8l8O8q9s2R9B7knx+7RyqJv+oKkl0G+eU8nBS+dYf/Je/0B4gXl4ZjUu1B4q7jo3e4QPCaQFZQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

@endsection

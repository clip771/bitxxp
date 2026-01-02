@extends('userlayout')

@section('content')
<div class="container-fluid mt--6">
    <div class="content-wrapper">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-lg">
                    <div class="card-body p-5">

                        {{-- TOPO --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h3 class="mb-1">Pagamento em USDT</h3>
                                <small class="text-muted">
                                    Envie exatamente o valor abaixo
                                </small>
                            </div>
                            <span class="badge badge-info">BEP20</span>
                        </div>

                        <hr>

                        @php
                            $endereco = 'TXXXXXXXXXXXXXXXXXXXXXXXXXXXX';
                            $total = number_format($gate->amount + $gate->charge, 2);
                        @endphp

                        {{-- TIMER --}}
                        <div class="alert alert-warning text-center mb-4">
                            Tempo restante para pagamento:
                            <strong id="timer">20:00</strong>
                        </div>

                        {{-- CONTEÚDO --}}
                        <div class="row align-items-center">
                            <div class="col-md-5 text-center mb-4 mb-md-0">
                                <img
                                    src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $endereco }}"
                                    alt="QR Code USDT"
                                >
                            </div>

                            <div class="col-md-7">

                                <div class="mb-3">
                                    <strong>Valor</strong>
                                    <div class="form-control">
                                        {{ $total }} USDT
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <strong>Rede</strong>
                                    <div class="form-control">
                                        BEP20 (BSC)
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <strong>Endereço de destino</strong>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="wallet" value="{{ $endereco }}" readonly>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-primary" onclick="copiar()">
                                                Copiar
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <small class="text-muted">
                                    ⚠ Envie apenas USDT (BEP20).  
                                    Envios incorretos podem resultar em perda de fundos.
                                </small>

                            </div>
                        </div>

                        <hr>

                        {{-- BOTÕES --}}
                        <div class="d-flex justify-content-center mt-4 gap-2">
                            <button onclick="gerarPDF()" class="btn btn-success">
                                Gerar comprovante
                            </button>

                            <a href="{{ route('osit.confirm', ['redirect' => 'fund']) }}"
                               class="btn btn-primary">
                                Continuar
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- JS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
// copiar endereço
function copiar() {
    const input = document.getElementById('wallet');
    input.select();
    document.execCommand('copy');
    alert('Endereço copiado');
}

// contador
let tempo = 20 * 60;
const timerEl = document.getElementById('timer');

setInterval(() => {
    const min = String(Math.floor(tempo / 60)).padStart(2, '0');
    const sec = String(tempo % 60).padStart(2, '0');
    timerEl.textContent = `${min}:${sec}`;
    if (tempo > 0) tempo--;
}, 1000);

// PDF Bitmine estilo banco
function gerarPDF() {
    const { jsPDF } = window.jspdf;

    const doc = new jsPDF({
        unit: 'pt',
        format: [320, 560]
    });

    const total = '{{ $total }}';
    const endereco = '{{ $endereco }}';
    const id = 'BTM-' + Math.random().toString(36).substring(2, 10).toUpperCase();
    const agora = new Date();
    const dataHora = agora.toLocaleDateString('pt-BR') + ' ' + agora.toLocaleTimeString('pt-BR');

    let y = 30;

    // topo azul
    doc.setFillColor(20, 110, 255);
    doc.rect(0, 0, 320, 80, 'F');

    doc.setTextColor(255,255,255);
    doc.setFont('Courier','bold');
    doc.setFontSize(22);
    doc.text('BITMINE', 160, 40, { align:'center' });

    doc.setFontSize(10);
    doc.text('COMPROVANTE DE PAGAMENTO', 160, 60, { align:'center' });

    y = 100;
    doc.setTextColor(0,0,0);
    doc.setFont('Courier','normal');
    doc.setFontSize(10);

    doc.text(`ID da Transação: ${id}`, 20, y); y+=18;
    doc.text(`Data/Hora: ${dataHora}`, 20, y); y+=18;
    doc.text(`Status: AGUARDANDO CONFIRMAÇÃO`, 20, y); y+=18;

    doc.line(20, y, 300, y); y+=20;

    doc.setFont('Courier','bold');
    doc.text('DETALHES DO PAGAMENTO', 20, y); y+=18;

    doc.setFont('Courier','normal');
    doc.text(`Valor: ${total} USDT`, 20, y); y+=16;
    doc.text(`Moeda: USDT (Tether)`, 20, y); y+=16;
    doc.text(`Rede: BEP20 (BSC)`, 20, y); y+=16;
    doc.text(`Taxa: Inclusa`, 20, y); y+=16;

    doc.line(20, y, 300, y); y+=20;

    doc.setFont('Courier','bold');
    doc.text('ENDEREÇO DE DESTINO', 20, y); y+=16;

    doc.setFont('Courier','normal');
    endereco.match(/.{1,28}/g).forEach(l => {
        doc.text(l, 20, y);
        y+=14;
    });

    doc.line(20, y, 300, y); y+=20;

    doc.setTextColor(180,0,0);
    doc.setFont('Courier','bold');
    doc.text('ATENÇÃO', 20, y); y+=16;

    doc.setFont('Courier','normal');
    doc.text('Este comprovante é informativo.', 20, y); y+=14;
    doc.text('Confirmação depende da blockchain.', 20, y); y+=14;

    const qr = new Image();
    qr.src = `https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=${endereco}`;

    qr.onload = function () {
        doc.addImage(qr, 'PNG', 100, y+10, 120, 120);
        y+=150;

        doc.setTextColor(120,120,120);
        doc.setFontSize(9);
        doc.text('Bitmine • Tecnologia Blockchain', 160, y, { align:'center' });

        // ÚNICA ALTERAÇÃO: ID aleatório no nome do arquivo
        doc.save(`comprovante-bitmine-${id}.pdf`);
    }
}
</script>
@endsection

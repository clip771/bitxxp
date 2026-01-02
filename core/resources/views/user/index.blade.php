@extends('userlayout')

@section('content')
<!-- Page content -->
<div class="container-fluid mt--6">
<div class="tradingview-widget-container" style="width: 100%; height: 74px;">

  <iframe scrolling="no" allowtransparency="true" frameborder="0" src="https://www.tradingview-widget.com/embed-widget/ticker-tape/?locale=en#%7B%22symbols%22%3A%5B%7B%22proName%22%3A%22BITSTAMP%3ABTCUSD%22%2C%22title%22%3A%22Bitcoin%22%7D%2C%7B%22proName%22%3A%22BITSTAMP%3AETHUSD%22%2C%22title%22%3A%22Ethereum%22%7D%2C%7B%22proName%22%3A%22BINANCE%3ABTCUSDT%22%2C%22title%22%3A%22btcpoint%22%7D%2C%7B%22proName%22%3A%22FX%3AEURUSD%22%2C%22title%22%3A%22ee%22%7D%5D%2C%22colorTheme%22%3A%22dark%22%2C%22largeChartUrl%22%3A%22%22%2C%22isTransparent%22%3Afalse%2C%22showSymbolLogo%22%3Atrue%2C%22displayMode%22%3A%22adaptive%22%2C%22width%22%3A%22100%25%22%2C%22height%22%3A74%2C%22utm_source%22%3A%22investmentadvanced.top%22%2C%22utm_medium%22%3A%22widget%22%2C%22utm_campaign%22%3A%22ticker-tape%22%2C%22page-uri%22%3A%22investmentadvanced.top%2Fdashboard%22%7D" title="ticker tape TradingView widget" lang="en" style="user-select: none; box-sizing: border-box; display: block; height: 74px; width: 100%;"></iframe>
 
  
<style>
	.tradingview-widget-copyright {
		font-size: 13px !important;
		line-height: 32px !important;
		text-align: center !important;
		vertical-align: middle !important;
		/* @mixin sf-pro-display-font; */
		font-family: -apple-system, BlinkMacSystemFont, 'Trebuchet MS', Roboto, Ubuntu, sans-serif !important;
		color: #B2B5BE !important;
	}

	.tradingview-widget-copyright .blue-text {
		color: #2962FF !important;
	}

	.tradingview-widget-copyright a {
		text-decoration: none !important;
		color: #B2B5BE !important;
	}

	.tradingview-widget-copyright a:visited {
		color: #B2B5BE !important;
	}

	.tradingview-widget-copyright a:hover .blue-text {
		color: #1E53E5 !important;
	}

	.tradingview-widget-copyright a:active .blue-text {
		color: #1848CC !important;
	}

	.tradingview-widget-copyright a:visited .blue-text {
		color: #2962FF !important;
	}
	</style></div>
<div class="slider mt-4 mb-4">

<style>
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

/* Painel */
.slider {
  position: relative;
  width: 100%;
  max-width: 100%;
  height: 250px;
  overflow: hidden;
  border-radius: 12px;
  background: #000;
}

/* Container das imagens */
.slides {
  display: flex;
  width: 100%;
  height: 100%;
  transition: transform 0.6s ease;
}

/* Slide individual */
.slide {
  min-width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Imagem SEM CORTE */
.slide img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  background: #000;
}

/* Áreas clicáveis esquerda / direita */
.nav {
  position: absolute;
  top: 0;
  width: 50%;
  height: 100%;
  cursor: pointer;
  z-index: 10;
}

.nav.left { left: 0; }
.nav.right { right: 0; }

/* Indicadores (bolinhas) */
.dots {
  position: absolute;
  bottom: 10px;
  width: 100%;
  display: flex;
  justify-content: center;
  gap: 8px;
  z-index: 20;
}

.dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: rgba(255,255,255,0.4);
  cursor: pointer;
}

.dot.active {
  background: #fff;
}

/* Responsivo */
@media (max-width: 600px) {
  .slider {
    height: 160px;
  }
}
</style>

<div class="slider mb-4">
  <div class="slides">
    <div class="slide"><img src="/btcApp/images/slider/img1.png" alt="Imagem 1"></div>
    <div class="slide"><img src="/btcApp/images/slider/img2.png" alt="Imagem 2"></div>
    <div class="slide"><img src="/btcApp/images/slider/img3.png" alt="Imagem 3"></div>
    <div class="slide"><img src="/btcApp/images/slider/img4.png" alt="Imagem 4"></div>
    <div class="slide"><img src="/btcApp/images/slider/img5.png" alt="Imagem 5"></div>
  </div>

  <!-- Navegação -->
  <div class="nav left"></div>
  <div class="nav right"></div>

  <!-- Bolinhas -->
  <div class="dots"></div>
</div>

<script>
const slides = document.querySelector('.slides');
const slideItems = document.querySelectorAll('.slide');
const dotsContainer = document.querySelector('.dots');
const prev = document.querySelector('.nav.left');
const next = document.querySelector('.nav.right');

let index = 0;
let interval;

/* Criar bolinhas */
slideItems.forEach((_, i) => {
  const dot = document.createElement('div');
  dot.classList.add('dot');
  if (i === 0) dot.classList.add('active');
  dot.addEventListener('click', () => {
    index = i;
    updateSlider();
    resetInterval();
  });
  dotsContainer.appendChild(dot);
});

const dots = document.querySelectorAll('.dot');

/* Atualiza slider */
function updateSlider() {
  slides.style.transform = `translateX(-${index * 100}%)`;
  dots.forEach(dot => dot.classList.remove('active'));
  dots[index].classList.add('active');
}

/* Próximo */
function nextSlide() {
  index = (index + 1) % slideItems.length;
  updateSlider();
}

/* Anterior */
function prevSlide() {
  index = (index - 1 + slideItems.length) % slideItems.length;
  updateSlider();
}

/* Auto slide 5 segundos */
function startInterval() {
  interval = setInterval(nextSlide, 3000);
}

function resetInterval() {
  clearInterval(interval);
  startInterval();
}

/* Eventos */
next.addEventListener('click', () => {
  nextSlide();
  resetInterval();
});

prev.addEventListener('click', () => {
  prevSlide();
  resetInterval();
});

/* Iniciar */
startInterval();
</script></div>

<div class="col-md-13">
<div class="card bg-dark border-0 mb-4">
  <div class="card-body">
    <h3 class="card-title mb-3 text-white">Calculadora de conversão</h3>

    <div class="form-group mb-3">
      <input type="number"
             id="value"
             class="form-control bg-dark text-white"
             placeholder="Digite o valor"
             oninput="convert()">
    </div>

    <div class="d-flex align-items-center mb-3">
      <select id="from" class="form-control bg-dark text-white" onchange="convert()">
        <option value="BRL">BRL</option>
        <option value="USD">USD</option>
        <option value="USDT">USDT</option>
        <option value="BTC">BTC</option>
      </select>

      <button class="btn btn-outline-light mx-2" onclick="invert()">🔄</button>

      <select id="to" class="form-control bg-dark text-white" onchange="convert()">
        <option value="BTC">BTC</option>
        <option value="USDT">USDT</option>
        <option value="USD">USD</option>
        <option value="BRL">BRL</option>
      </select>
    </div>

    <div class="alert alert-secondary text-center mb-0">
      <strong id="result">—</strong>
    </div>
  </div>
</div>

  <div class="content-wrapper">
  <div class="row">
    <div class="col-lg-8">
      <div class="row">

          <div class="col-lg-6">
            <div class="card bg-dark border-0">
              <!-- Card body -->

              <div class="card-body">
                <div class="row">
                  
                  <div class="col">
                    <h5 class="card-title text-muted mb-0 text-white">Lucro disponível</h5>
                    <span class="h2 font-weight-bold mb-0 text-yellow">{{substr($user->profit,0,9)}}BTC</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
          <div class="card bg-dark borer-0">
            <!-- Card body -->
            <div class="card-body">
              <div class="row">
                <div class="col">
                  <h5 class="card-title text-muted mb-0 text-white">Ganhos por indicação</h5>
                  <span class="h2 font-weight-bold mb-0 text-yellow">{{substr($user->ref_bonus,0,6)}}BTC</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>


<div class="row mt-0.02">
  <div class="col-lg-12">
    <div class="card bg-dark">
      <div class="card-header bg-transparent">
        <h6 class="surtitle text-yellow">Últimas 5 operações de mineração</h6>
        <h5 class="h3 mb-0 text-white">Acompanhamento do progresso</h5>
      </div>
      <div class="card-body">
        <ul class="list-group list-group-flush list my--3">
          @foreach($profit as $k=>$val)
          <li class="list-group-item px-0 bg-dark">
            <div class="row align-items-center">
              <div class="col">
                <h5 class="text-white">{{$val->trx}} <span class="text-yellow">@ {{$val->plan->hashrate}}</span></h5>
                <div class="progress progress-xs mb-0">
                  <div class="progress-bar bg-yellow" role="progressbar" style="width: {{($val->profit*100)/$val->amount}}%;"></div>
                </div>
              </div>
            </div>
          </li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Gráfico avançado TradingView -->
<div class="row mt-4 mb-4"> <!-- mt-4: distância do card acima, mb-4: distância do próximo card -->
  <div class="col-lg-12">
    <div class="card-body p-0" style="min-height: 650px;">
      <div class="tradingview-widget-container" style="height: 650px; width: 100%;">
        <iframe 
          src="https://www.tradingview-widget.com/embed-widget/advanced-chart/?locale=en#%7B%22allow_symbol_change%22%3Atrue%2C%22symbol%22%3A%22BITSTAMP%3ABTCUSD%22%2C%22theme%22%3A%22dark%22%2C%22autosize%22%3Afalse%2C%22height%22%3A650%2C%22width%22%3A%22100%25%22%7D" 
          style="width:100%; height:100%; border:0;" 
          frameborder="0" 
          allowtransparency="true" 
          scrolling="no">
        </iframe>
      </div>
    </div>
  </div>
</div>
      <div class="row">
        <div class="col-md-6">
          <div class="">
          @if($set->upgrade_status==1)
            @if($user->upgrade==0)
            <div class="card bg-dark shadow">
              <!-- Card header -->
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-8">
                    <!-- Title -->
                    <h5 class="h4 mb-0 text-white">Comece a receber bônus</h5>
                  </div>
                </div>
                <p class="card-text mb-4 text-white">Agora você pode receber determinado bônus do lucro total após o término da atividade de mineração.</p>
                <a href="#" data-toggle="modal" data-target="#modal-formx" class="btn btn-sm btn-neutral">Aprimorar conta</a>
                <div class="modal fade" id="modal-formx" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
                  <div class="modal-dialog modal- modal-dialog-centered modal-sm" role="document">
                    <div class="modal-content">
                      <div class="modal-body p-0">
                        <div class="card border-0 mb-0">
                          <div class="card-body px-lg-5 py-lg-5">
                            <div class="text-left mt-2 mb-3">Não deixe seu dinheiro parado aí; faça upgrade da sua conta e comece a receber bônus</div> 
                            <div class="text-left mt-2 mb-3">Custos da taxa de upgrade {{$set->upgrade_fee}}BTC</div> 
                              <div class="text-left">
                              <a href="{{route('user.upgrade')}}" class="btn btn-neutral">Upgrade</a>
                              </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div> 
              </div>
            </div>
          @endif 
        @endif 

          </div>
        </div> 


<div class="col-md-6">
  <div class="card bg-dark border-0 mb-4">
    <div class="card-header bg-transparent">
      <h3 class="mb-0 text-white">Últimas Notícias Cripto</h3>
    </div>
    <div class="card-body p-2">
      <div class="slider-wrapper" style="overflow:hidden; width:100%; height:180px; position:relative;">
        <div class="slides-inner" style="display:flex; transition: transform 0.5s ease; height:100%;"></div>
      </div>
    </div>
  </div>
</div>



        <div class="col-md-12">

          <div class="card bg-dark">
            <!-- Card header -->
            <div class="card-header bg-transparent">
              <div class="row align-items-center">
                <div class="col-8">
                  <!-- Surtitle -->
                  <h6 class="surtitle text-yellow">Todas suas operações de mineração</h6>
                  <!-- Title -->
                  <h5 class="h3 mb-0 text-white">Acompanhamento do progresso</h5>
                </div>
              </div>
            </div>
            <!-- Card body -->
            <div class="card-body">
              <!-- List group -->
              <ul class="list-group list-group-flush list my--3">
              @foreach($profit as $k=>$val)
                <li class="list-group-item px-0 bg-dark">
                  <div class="row align-items-center">
                    <div class="col">
                      <h5 class="text-white">{{$val->trx}} <span class="text-yellow">@ {{$val->plan->hashrate}}</span></h5>
                      <div class="progress progress-xs mb-0">
                        <div class="progress-bar bg-yellow" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: {{($val->profit*100)/$val->amount}}%;"></div>
                      </div>
                    </div>
                  </div>
                </li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>      
      </div>
    </div>
     <div class="col-lg-4">
      @if($set->kyc==1)
      <div class="card bg-dark">
        <!-- Card image -->
        <!-- List group -->
        <!-- Card body -->
        <div class="card-body">
          <h3 class="card-title mb-3 text-white">Verificação de identidade</h3>
          <p class="card-text mb-4 text-white">Envie um documento de identidade, por exemplo, carteira de motorista, título de eleitor, passaporte internacional, RG.</p>
          <span class="badge badge-pill text-yellow">
            @if($user->kyc_status==0)
              Não verificado
            @else
              Verificado
            @endif
          </span>

            @if(empty($user->kyc_link))
            <div class="row align-items-center">
                <div class="col-12 text-right">
                  <a href="{{route('user.profile')}}#kyc" class="btn btn-sm btn-neutral">Enviar</a>
                </div>
            </div>
            @endif
        </div>
      </div>
      @endif
      @if($set->referral==1)
<div class="card bg-dark">
  <div class="card-header bg-transparent header-elements-inline">
    <h3 class="mb-0 text-white">Link de indicação</h3>
  </div>

  <div class="card-body">
    <p class="text-white">
      Recarregue automaticamente o saldo da sua conta compartilhando seu link.
    </p>

    <div class="form-group">
      <div class="input-group">
        <input type="text"
               id="referralLink"
               readonly
               class="form-control bg-dark text-yellow"
               value="{{url('/')}}/referral/{{$user->username}}">

        <div class="input-group-append">
          <button class="btn btn-outline-primary"
                  type="button"
                  onclick="copyReferralLink()">
            <i class="fas fa-copy mr-1"></i> Copiar
          </button>
        </div>
      </div>
    </div>

    <small id="copyMsg" class="text-success d-none">
      Link copiado!
    </small>
  </div>
</div>

<div class="card bg-dark border-0 mb-4">
  <div class="card-body">
    <h3 class="card-title mb-3 text-white">Redes Sociais</h3>

    <p class="text-white mb-4">
      Fale conosco ou participe da nossa comunidade.
    </p>

    <!-- Telegram -->
    <a href="https://t.me/seugrupo"
       target="_blank"
       class="btn btn-outline-primary btn-block mb-3">
      <i class="fab fa-telegram-plane mr-2"></i>
      Telegram
    </a>

    <!-- WhatsApp -->
    <a href="https://wa.me/5599999999999"
       target="_blank"
       class="btn btn-outline-success btn-block">
      <i class="fab fa-whatsapp mr-2"></i>
      WhatsApp
    </a>
  </div>
</div>

      @endif
  </div>  </div>
@stop

<script>
let BTC_USDT = 0;
let USDT_BRL = 0;
let USD_BRL = 0;

async function loadRates() {
  try {
    const btc = await fetch('https://api.binance.com/api/v3/ticker/price?symbol=BTCUSDT');
    const usdt = await fetch('https://api.binance.com/api/v3/ticker/price?symbol=USDTBRL');
    const usd = await fetch('https://economia.awesomeapi.com.br/json/last/USD-BRL');

    BTC_USDT = parseFloat((await btc.json()).price);
    USDT_BRL = parseFloat((await usdt.json()).price);
    USD_BRL = parseFloat((await usd.json()).USDBRL.bid);
  } catch (e) {
    console.error('Erro ao carregar cotações', e);
  }
}

function toBRL(value, currency) {
  if (currency === 'BTC') return value * BTC_USDT * USDT_BRL;
  if (currency === 'USDT') return value * USDT_BRL;
  if (currency === 'USD') return value * USD_BRL;
  return value;
}

function fromBRL(value, currency) {
  if (currency === 'BTC') return value / (BTC_USDT * USDT_BRL);
  if (currency === 'USDT') return value / USDT_BRL;
  if (currency === 'USD') return value / USD_BRL;
  return value;
}

function convert() {
  const value = parseFloat(document.getElementById('value').value);
  const from = document.getElementById('from').value;
  const to = document.getElementById('to').value;

  if (isNaN(value) || value <= 0) {
    document.getElementById('result').innerText = '—';
    return;
  }

  const brl = toBRL(value, from);
  const result = fromBRL(brl, to);

  document.getElementById('result').innerText =
    result.toLocaleString(
      to === 'BTC' ? 'en-US' : 'pt-BR',
      { maximumFractionDigits: to === 'BTC' ? 8 : 2 }
    );
}

function invert() {
  const from = document.getElementById('from');
  const to = document.getElementById('to');
  [from.value, to.value] = [to.value, from.value];
  convert();
}

loadRates();
setInterval(loadRates, 30000);




</script>



<script>
document.addEventListener("DOMContentLoaded", function(){
  const container = document.querySelector('.slides-inner');
  let index = 0;
  let slidesCount = 0;
  let interval;

  async function loadNews() {
    try {
      const res = await fetch("https://api.rss2json.com/v1/api.json?rss_url=https://br.cointelegraph.com/rss");
      const data = await res.json();

      container.innerHTML = '';
      const items = data.items.slice(0,5);
      slidesCount = items.length;

      items.forEach(item => {
        const imgMatch = item.content.match(/<img.*?src="(.*?)"/);
        const imgSrc = imgMatch ? imgMatch[1] : "https://via.placeholder.com/400x200?text=Sem+imagem";

        const slide = document.createElement('div');
        slide.style.minWidth = "100%";
        slide.style.height = "100%";
        slide.style.position = "relative";

        slide.innerHTML = `<a href="${item.link}" target="_blank" style="display:block; width:100%; height:100%;">
                             <img src="${imgSrc}" style="width:100%; height:100%; object-fit:cover; filter:brightness(0.65);" />
                             <div style="position:absolute; bottom:8px; left:8px; right:8px; color:#FFD700; font-weight:bold; font-size:13px;">${item.title}</div>
                           </a>`;

        container.appendChild(slide);
      });

      startSlider();

    } catch(e){
      console.error(e);
      container.innerHTML = '<div style="color:white;">Erro ao carregar notícias</div>';
    }
  }

  function nextSlide(){
    index = (index + 1) % slidesCount;
    container.style.transform = `translateX(-${index*100}%)`;
  }

  function startSlider(){
    clearInterval(interval);
    interval = setInterval(nextSlide,4000);
  }

  loadNews();
});
</script>

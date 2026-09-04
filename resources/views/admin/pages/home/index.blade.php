@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<ol class="breadcrumb">
  <li class="breadcrumb-item active"><a href="{{ route('admin.index') }}"><strong>Home </strong></a></li> </ol>

@stop

@section('content')

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-ban mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

<div class="row">
  <div class="col-md-12">
    <div class="card card-default">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-bullhorn"></i>
          Bem vindo Ao Sistema de Estoque StockLite
        </h3>
      </div>
      <!-- /.card-header -->
      <div class="card-body" style="display: none;">
        <div class="callout callout-info">
          <h5>
<p>Administração StockLite</p></h5>
        </div>

      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>
</div>

<div class="row justify-content-end">
  <div class="col-md-4">
    <form action="{{ route('admin.index') }}" method="GET">
      <div class="form-group">
        <label for="view">Visualização</label>
        <select name="view" id="view" class="form-control" onchange="this.form.submit()">
          <option value="movimentacoes" {{ $viewMode === 'movimentacoes' ? 'selected' : '' }}>Movimentações</option>
          <option value="produtos" {{ $viewMode === 'produtos' ? 'selected' : '' }}>Produtos</option>
        </select>
      </div>
    </form>
  </div>
</div>



</div>
<div class="row">

  @php
    $colors = ['info', 'success', 'warning', 'danger', 'secondary', 'primary'];
    $cont = 0;
  @endphp

  @php
    $items = $viewMode === 'produtos' ? $qtd_produtos : $qtd_unidades;
  @endphp

  @foreach ($items as $value)
    @php
      $color = $colors[$cont % count($colors)];
      $cont++;
    @endphp
    <div class="col-lg-3 col-12">
      <div class="small-box bg-{{ $color }}">
        <div class="inner">
          <p>{{ $value->nome }}</p>
          <h3>{{ $value->total }}</h3>
        </div>
        <div class="icon">
          <i class="ion ion-bag"></i>
        </div>
        <a href="{{ route('relatorios.movimentacoes') }}" class="small-box-footer">Visualizar movimentação <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
  @endforeach


</div>
<!-- DONUT CHART -->
<div class="card-body">
  <canvas id="donutChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
</div>
<!-- /.card-body -->
</div>
<!-- /.card -->
<script src=" {{ asset('site/plugins/jquery/jquery.min.js') }}" type="text/javascript"></script>
<script src=" {{ asset('site/plugins/bootstrap/js/bootstrap.bundle.min.js') }}" type="text/javascript"></script>
<script src=" {{ asset('site/plugins/chart.js/Chart.min.js') }}" type="text/javascript"></script>
<script src=" {{ asset('site/dist/js/adminlte.min.js') }}" type="text/javascript"></script>



<script>
  $(function() {

    /* ChartJS
     * -------
     * Here we will create a few charts using ChartJS
     */
    //-------------
    //- DONUT CHART -
    //-------------
    // Get context with jQuery - using jQuery's .get() method.
    var donutChartCanvas = $('#donutChart').get(0).getContext('2d')
    var donutData = {

      labels: [
        @foreach ($items as $value)
          '{{ $value->nome }}',
        @endforeach
      ],
      datasets: [{
        data: [
          @foreach ($items as $value)
            '{{ $value->total }}',
          @endforeach
        ],
        backgroundColor: ['#17a2b8', '#28a745', '#ffc107', '#dc3545', '#343a40', '#6c757d'],
      }]
    }
    var donutOptions = {
      maintainAspectRatio: false,
      responsive: true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions
    })
  })
</script>


@stop
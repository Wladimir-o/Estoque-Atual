@extends('adminlte::page')

@section('title', 'Usuários')

@section('content_header')
<ol class="breadcrumb">
  <li class="breadcrumb-item active"><a href="{{ route('admin.index') }}"><strong>Home </strong></a></li> </ol>

@stop

@section('content')

<div class="row">
  <div class="col-md-12">
    <div class="card card-default">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-bullhorn"></i>
          Bem vindo Ao Inventário-Ses-Pe
        </h3>
      </div>
      <!-- /.card-header -->
      <div class="card-body" style="display: none;">
        <div class="callout callout-info">
          <h5>
<p>Administração  Inventário Ses Pe</p></h5>
        </div>

      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>
</div>
<h1> Dashboard  Inventário Ses-Pe </h1><br>



</div>
<div class="row">

  <?php
  $color[0] = "info";
  $color[1] = "success";
  $color[2] = "warning";
  $color[3] = "danger";
  //$color[4] = "dark";
  $cont = 0;

  foreach ($qtd_agravos as $value) {
    if ($cont >= 4) {
      continue;
    }
  ?>
    <div class="col-lg-3 col-12">

      <div class="small-box bg-{{$color[$cont]}}">
        <div class="inner">

          <p>{{ $value->title }}</p>
          <h3>{{ $value->total }}</h3>


        </div>
        <div class="icon">
          <i class="ion ion-bag"></i>
        </div>
        <a href="lista_resposta/{{$value->title}}" class="small-box-footer">Lista de Respostas <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>

  <?php $cont++;
  } ?>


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
        <?php foreach ($qtd_agravos as $value) {  ?> '{{$value->title}}',
        <?php }  ?>
      ],
      datasets: [{
        data: [
          <?php foreach ($qtd_agravos as $value) {  ?> '{{$value->total}}',
          <?php }  ?>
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
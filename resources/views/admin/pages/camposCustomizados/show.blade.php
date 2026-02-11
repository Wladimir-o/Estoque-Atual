@extends('adminlte::page')

@section('title', "Movimentação")

@section('content_header')
<div class="row">
  <div class="col-md-12">
    <ol class="breadcrumb float-sm-left">
      <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Home</a></li>
      <li class="breadcrumb-item active"><a href="{{ route('admin.camposCustomizados') }}"><strong> Movimetação do Produto</strong></a></li>
    </ol>
  </div>
</div>
<h1> Movimetação do Produto <b>{{ $camposCustomizados->title }}</b> </h1>
@stop

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">

      <div class="card-body table-responsive p-0" style="height: 300px;">
        <table class="table table-head-fixed">
          <thead>
            <tr>
              <th>Nome Campo</th>
              <th>Categoria</th>
              <th>Descrição</th>
              <th>Ativo</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>{{ $camposCustomizados->nome_campo}}</td>
              <td>{{ $camposCustomizados->tipo_do_campo}}</td>
              <td>{{ $camposCustomizados->opcoes_resposta }}</td>
              <td>
                <div>
                  <input type="radio" name="ativo" id="true" value="1" <?php if ($camposCustomizados->obrigatorio == 1) {
                                                                          echo "checked";
                                                                        } ?>>
                  <label class="text-bold" for="sim">Sim</label>
                  <input type="radio" name="ativo" id="false" value="0" <?php if ($camposCustomizados->obrigatorio == 0) {
                                                                          echo "checked";
                                                                        } ?>>
                  <label for="Não">Não</label>
              </td>
            </tr>
          </tbody>
        </table>

      </div>
      <div class="card-footer clearfix">
        <a href="{{ route('camposCustomizados.edit', $camposCustomizados->id) }}" class="btn btn-warning float-right"><i class="fas fa-exclamation-circle"></i>Editar</a>
        <a href="{{ route('camposCustomizados.destroy', $camposCustomizados->id) }}" class="btn btn-danger float-right"><i class="fas fa-trash"></i>Deletar</a>
      </div>
    </div>
  </div>
</div>


</tr>
</thead>
<tbody>




</tbody>
</table>
</div>
</div>
</div>
</div>
</div>


</div>
</div>

@endsection
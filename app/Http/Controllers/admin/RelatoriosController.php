<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Movimentacao;
use App\Models\Produto;
use App\Models\Unidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RelatoriosController extends Controller
{
    public function index()
    {
        return view('admin.pages.relatorios.index');
    }

    public function movimentacoes(Request $request)
    {
        $filters = [
            'data_inicio' => $request->input('data_inicio'),
            'data_fim' => $request->input('data_fim'),
            'id_unidade' => $request->input('id_unidade'),
            'id_produto' => $request->input('id_produto'),
            'tipo' => $request->input('tipo'),
        ];

        $query = Movimentacao::with(['produto.categoria', 'user'])
            ->orderBy('created_at', 'desc');

        if (!empty($filters['data_inicio'])) {
            $inicio = Carbon::parse($filters['data_inicio'])->startOfDay();
            $query->where('created_at', '>=', $inicio);
        }

        if (!empty($filters['data_fim'])) {
            $fim = Carbon::parse($filters['data_fim'])->endOfDay();
            $query->where('created_at', '<=', $fim);
        }

        if (!empty($filters['id_unidade'])) {
            $query->where('id_unidade', $filters['id_unidade']);
        }

        if (!empty($filters['id_produto'])) {
            $query->where('id_produto', $filters['id_produto']);
        }

        if (!empty($filters['tipo'])) {
            $query->where('tipo', $filters['tipo']);
        }

        $movimentacoes = $query->get();
        $unidades = Unidade::orderBy('nome')->get();
        $produtos = Produto::orderBy('nome')->get();

        $emitidoEm = now();

        return view('admin.pages.relatorios.movimentacoes', compact('movimentacoes', 'emitidoEm', 'filters', 'unidades', 'produtos'));
    }

    public function exportMovimentacoes(Request $request)
    {
        $filters = [
            'data_inicio' => $request->input('data_inicio'),
            'data_fim' => $request->input('data_fim'),
            'id_unidade' => $request->input('id_unidade'),
            'id_produto' => $request->input('id_produto'),
            'tipo' => $request->input('tipo'),
        ];

        $query = Movimentacao::with(['produto.categoria', 'user'])
            ->orderBy('created_at', 'desc');

        if (!empty($filters['data_inicio'])) {
            $inicio = Carbon::parse($filters['data_inicio'])->startOfDay();
            $query->where('created_at', '>=', $inicio);
        }

        if (!empty($filters['data_fim'])) {
            $fim = Carbon::parse($filters['data_fim'])->endOfDay();
            $query->where('created_at', '<=', $fim);
        }

        if (!empty($filters['id_unidade'])) {
            $query->where('id_unidade', $filters['id_unidade']);
        }

        if (!empty($filters['id_produto'])) {
            $query->where('id_produto', $filters['id_produto']);
        }

        if (!empty($filters['tipo'])) {
            $query->where('tipo', $filters['tipo']);
        }

        $movimentacoes = $query->get();

        $fileName = 'relatorio_movimentacoes_' . now()->format('Ymd_His') . '.csv';

        $callback = function () use ($movimentacoes) {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            echo "\xEF\xBB\xBF";
            fputcsv($handle, [
                'Data Hora Emissao',
                'Data Hora Movimentacao',
                'Produto',
                'Categoria',
                'Numero SEI',
                'Tipo',
                'Usuario'
            ], ';');

            $emitidoEm = now()->format('d/m/Y H:i:s');
            foreach ($movimentacoes as $movimentacao) {
                $produto = $movimentacao->produto ? $movimentacao->produto->nome : '--';
                $categoria = $movimentacao->produto && $movimentacao->produto->categoria
                    ? $movimentacao->produto->categoria->title
                    : '--';
                $usuario = $movimentacao->user ? $movimentacao->user->name : '--';

                fputcsv($handle, [
                    $emitidoEm,
                    $movimentacao->created_at ? $movimentacao->created_at->format('d/m/Y H:i:s') : '--',
                    $produto,
                    $categoria,
                    $movimentacao->numero_sei,
                    $movimentacao->tipo,
                    $usuario
                ], ';');
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function produtosPorUnidade(Request $request)
    {
        $filters = [
            'data_inicio' => $request->input('data_inicio'),
            'data_fim' => $request->input('data_fim'),
            'id_unidade' => $request->input('id_unidade'),
            'id_produto' => $request->input('id_produto'),
            'tipo' => $request->input('tipo'),
        ];

        $unidades = Unidade::orderBy('nome')->get();
        $produtos = Produto::orderBy('nome')->get();

        $totais = DB::table('unidades')
            ->leftJoin('movimentacoes', 'movimentacoes.id_unidade', '=', 'unidades.id')
            ->select(
                'unidades.id',
                'unidades.nome',
                DB::raw('COUNT(DISTINCT movimentacoes.id_produto) as total_produtos')
            );

        if (!empty($filters['data_inicio'])) {
            $inicio = Carbon::parse($filters['data_inicio'])->startOfDay();
            $totais->where('movimentacoes.created_at', '>=', $inicio);
        }

        if (!empty($filters['data_fim'])) {
            $fim = Carbon::parse($filters['data_fim'])->endOfDay();
            $totais->where('movimentacoes.created_at', '<=', $fim);
        }

        if (!empty($filters['id_unidade'])) {
            $totais->where('unidades.id', $filters['id_unidade']);
        }

        if (!empty($filters['id_produto'])) {
            $totais->where('movimentacoes.id_produto', $filters['id_produto']);
        }

        if (!empty($filters['tipo'])) {
            $totais->where('movimentacoes.tipo', $filters['tipo']);
        }

        $totais = $totais
            ->groupBy('unidades.id', 'unidades.nome')
            ->orderBy('unidades.nome')
            ->get();

        $produtosPorUnidadeQuery = DB::table('movimentacoes')
            ->join('produtos', 'produtos.id', '=', 'movimentacoes.id_produto')
            ->join('unidades', 'unidades.id', '=', 'movimentacoes.id_unidade')
            ->select(
                'unidades.id as unidade_id',
                'unidades.nome as unidade_nome',
                'produtos.id as produto_id',
                'produtos.nome as produto_nome',
                'produtos.numero_tombamento'
            );

        if (!empty($filters['data_inicio'])) {
            $inicio = Carbon::parse($filters['data_inicio'])->startOfDay();
            $produtosPorUnidadeQuery->where('movimentacoes.created_at', '>=', $inicio);
        }

        if (!empty($filters['data_fim'])) {
            $fim = Carbon::parse($filters['data_fim'])->endOfDay();
            $produtosPorUnidadeQuery->where('movimentacoes.created_at', '<=', $fim);
        }

        if (!empty($filters['id_unidade'])) {
            $produtosPorUnidadeQuery->where('unidades.id', $filters['id_unidade']);
        }

        if (!empty($filters['id_produto'])) {
            $produtosPorUnidadeQuery->where('produtos.id', $filters['id_produto']);
        }

        if (!empty($filters['tipo'])) {
            $produtosPorUnidadeQuery->where('movimentacoes.tipo', $filters['tipo']);
        }

        $produtosPorUnidade = $produtosPorUnidadeQuery
            ->distinct()
            ->orderBy('unidades.nome')
            ->orderBy('produtos.nome')
            ->get()
            ->groupBy('unidade_id');

        $emitidoEm = now();

        return view('admin.pages.relatorios.produtos_unidade', compact('totais', 'produtosPorUnidade', 'emitidoEm', 'filters', 'unidades', 'produtos'));
    }

    public function entradasSaidasPorProduto(Request $request)
    {
        $filters = [
            'data_inicio' => $request->input('data_inicio'),
            'data_fim' => $request->input('data_fim'),
            'id_produto' => $request->input('id_produto'),
            'tipo' => $request->input('tipo'),
        ];

        $produtos = Produto::orderBy('nome')->get();

        $movimentacoes = collect();
        $totalEntradas = 0;
        $totalSaidas = 0;

        if (!empty($filters['id_produto'])) {
            $query = Movimentacao::with(['unidade', 'user'])
                ->where('id_produto', $filters['id_produto'])
                ->orderBy('created_at', 'asc');

            if (!empty($filters['data_inicio'])) {
                $inicio = Carbon::parse($filters['data_inicio'])->startOfDay();
                $query->where('created_at', '>=', $inicio);
            }

            if (!empty($filters['data_fim'])) {
                $fim = Carbon::parse($filters['data_fim'])->endOfDay();
                $query->where('created_at', '<=', $fim);
            }

            if (!empty($filters['tipo'])) {
                $query->where('tipo', $filters['tipo']);
            }

            $movimentacoes = $query->get();
            $totalEntradas = $movimentacoes->where('tipo', 'entrada')->sum('quantidade');
            $totalSaidas = $movimentacoes->where('tipo', 'saida')->sum('quantidade');
        }

        $emitidoEm = now();

        return view('admin.pages.relatorios.entradas_saidas_produto', compact('movimentacoes', 'totalEntradas', 'totalSaidas', 'emitidoEm', 'filters', 'produtos'));
    }
}

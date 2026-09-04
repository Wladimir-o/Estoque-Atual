<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
   //Routas dos Formularios do Layouts Menu
Route::post('notifique/contato', [App\Http\Controllers\Site\ContatoController::class, 'create'])->name('create_contato');
Route::get('notifique/contato', [App\Http\Controllers\Site\ContatoController::class, 'contato'])->name('notifique.contato');
Route::any('contato/detalhes/{id}', [App\Http\Controllers\Site\ContatoController::class, 'interna_contato'])->name('interna_contato');
Route::any('notifique/deteccao', [App\Http\Controllers\Site\DeteccaoController::class, 'deteccao'])->name('notifique.deteccao');
Route::get('/',  [App\Http\Controllers\Site\HomeController::class, 'index'])->name('index');
Route::any('notifique/formulario_srag', [App\Http\Controllers\Site\FormularioSragController::class, 'index'])->name('notifique_formulario_srag');
Route::POST('notifique/formulario/cadastrar', [App\Http\Controllers\Site\FormularioSragController::class, 'cadastrar'])->name('notifique_formulario_srag_cadastrar');
Route::POST('notifique/formulario-dinamico/cadastrar', [App\Http\Controllers\Site\FormularioController::class, 'cadastrar'])->name('notifique_formulario_dinamico_cadastrar'); // dinamico, mais novo
Route::any('notifique/formulario', [App\Http\Controllers\Site\FormularioController::class, 'index'])->name('notifique_formulario');
Route::any('notifique/formulario-dinamico', [App\Http\Controllers\Site\FormularioController::class, 'indexDinamico'])->name('notifique_formulario_dinamico');
Route::get('notifique/monta-formulario-dinamico', [App\Http\Controllers\Site\FormularioController::class, 'montaDinamico'])->name('monta_formulario_dinamico');




Auth::routes();
Route::group(['middleware' => ['auth']], function () {

    Route::get('admin/index', [App\Http\Controllers\admin\AdminController::class, 'index'])->name('admin.index');


    // Noticias
    Route::get('admin/noticias', [App\Http\Controllers\admin\NoticiasController::class, 'index'])->name('admin.noticias');
    Route::any('noticias/index', [App\Http\Controllers\admin\NoticiasController::class, 'search'])->name('noticias.search');
    Route::any('noticias/detalhes/{id}', [App\Http\Controllers\admin\NoticiasController::class, 'indexInterna'])->name('noticias.index_interna');
    Route::any('notifique/index', [App\Http\Controllers\Site\NotifiqueController::class, 'index'])->name('notifique.index');
    Route::get('admin/noticias/edit', [App\Http\Controllers\admin\NoticiasController::class, 'edit'])->name('noticias.edit');
    Route::get('admin/noticias/create', [App\Http\Controllers\admin\NoticiasController::class, 'create'])->name('noticias.create');
    Route::POST('admin/noticias/create', [App\Http\Controllers\admin\NoticiasController::class, 'store'])->name('noticias.store');
    Route::get('admin/noticias/show/{id}', [App\Http\Controllers\admin\NoticiasController::class, 'show'])->name('noticia.show');
    Route::POST('admin/noticias/file/{id}', [App\Http\Controllers\admin\NoticiasController::class, 'file'])->name('noticias.file');
    Route::get('admin/noticias/edit/{id}', [App\Http\Controllers\admin\NoticiasController::class, 'edit'])->name('noticia.edit');
    Route::POST('admin/noticias/update/{id}', [App\Http\Controllers\admin\NoticiasController::class, 'update'])->name('noticias.update');
    Route::get('admin/noticias/destroy/{id}', [App\Http\Controllers\admin\NoticiasController::class, 'destroy'])->name('noticia.destroy');


 
    
    // Route::get('notifique/contato', [App\Http\Controllers\Site\Contato::class, 'index'])->name('contatos');
    // Route::any('notifique/contato/search', [App\Http\Controllers\Site\Contato::class, 'search'])->name('contatos.search');
    // Route::get('notifique/contato/edit', [App\Http\Controllers\Site\Contato::class, 'edit'])->name('contatos.edit');
    // Route::get('notifique/contato/create', [App\Http\Controllers\Site\Contato::class, 'create'])->name('contatos.create');
    // Route::POST('notifique/contato/create', [App\Http\Controllers\Site\ContatoController::class, 'store'])->name('contatos.store');
    // Route::get('notifique/contato/show/{id}', [App\Http\Controllers\Site\ContatoController::class, 'show'])->name('contatos.show');
    // Route::POST('notifique/contato/file/{id}', [App\Http\Controllers\Site\ContatoController::class, 'file'])->name('contatos.file');
    // Route::get('notifique/contato/edit/{id}', [App\Http\Controllers\Site\ContatoController::class, 'edit'])->name('contatos.edit');
    // Route::POST('notifique/contato/update/{id}', [App\Http\Controllers\Site\ContatoController::class, 'update'])->name('contatos.update');
    // Route::get('notifique/contato/destroy/{id}', [App\Http\Controllers\Site\ContatoController::class, 'destroy'])->name('contatos.destroy');


    // Routas dos Formularios Notifique/categorias
    //Route::any('/', [App\Http\Controllers\Site\FormularioController::class, 'index'])->name('notifique_formulario');

    // Routes dos Formularios Notifique Categoria
    Route::get('admin/categorias', [App\Http\Controllers\admin\CategoriasController::class, 'index'])->name('admin.categorias');
    //Route::get('admin/categorias/find/{keyword}', [App\Http\Controllers\admin\CategoriasController::class, 'find'])->name('categorias.find');
    Route::any('categorias/search', [App\Http\Controllers\admin\CategoriasController::class, 'search'])->name('categorias.search');
    Route::get('admin/categorias/edit', [App\Http\Controllers\admin\CategoriasController::class, 'edit'])->name('categorias.edit');
    Route::get('admin/categorias/create', [App\Http\Controllers\admin\CategoriasController::class, 'create'])->name('categorias.create');
    Route::POST('admin/categorias/create', [App\Http\Controllers\admin\CategoriasController::class, 'store'])->name('categorias.store');
    Route::get('admin/categorias/show/{id}', [App\Http\Controllers\admin\CategoriasController::class, 'show'])->name('categorias.show');
    Route::POST('admin/categorias/file/{id}', [App\Http\Controllers\admin\CategoriasController::class, 'file'])->name('categorias.file');
    Route::get('admin/categorias/edit/{id}', [App\Http\Controllers\admin\CategoriasController::class, 'edit'])->name('categorias.edit');
    Route::POST('admin/categorias/update/{id}', [App\Http\Controllers\admin\CategoriasController::class, 'update'])->name('categorias.update');
    Route::get('admin/categorias/destroy/{id}', [App\Http\Controllers\admin\CategoriasController::class, 'destroy'])->name('categoria.destroy');


    // Agravos
    Route::get('admin/agravos', [App\Http\Controllers\admin\AgravosController::class, 'index'])->name('admin.agravos');
    Route::any('agravos/search', [App\Http\Controllers\admin\AgravosController::class, 'search'])->name('agravos.search');
    Route::get('admin/agravos/edit', [App\Http\Controllers\admin\AgravosController::class, 'edit'])->name('agravos.edit');
    Route::get('admin/agravos/create', [App\Http\Controllers\admin\AgravosController::class, 'create'])->name('agravos.create');
    Route::POST('admin/agravos/create', [App\Http\Controllers\admin\AgravosController::class, 'store'])->name('agravos.store');
    Route::get('admin/agravos/show/{id}', [App\Http\Controllers\admin\AgravosController::class, 'show'])->name('agravos.show');
    Route::POST('admin/agravos/file/{id}', [App\Http\Controllers\admin\AgravosController::class, 'file'])->name('agravos.file');
    Route::get('admin/agravos/edit/{id}', [App\Http\Controllers\admin\AgravosController::class, 'edit'])->name('agravos.edit');
    Route::POST('admin/agravos/update/{id}', [App\Http\Controllers\admin\AgravosController::class, 'update'])->name('agravos.update');
    Route::get('admin/agravos/destroy/{id}', [App\Http\Controllers\admin\AgravosController::class, 'destroy'])->name('agravo.destroy');

    // Produtos
    Route::get('admin/produtos', [App\Http\Controllers\admin\ProdutosController::class, 'index'])->name('admin.produtos');
    Route::get('admin/produtos/create', [App\Http\Controllers\admin\ProdutosController::class, 'create'])->name('produtos.create');
    Route::POST('admin/produtos/create', [App\Http\Controllers\admin\ProdutosController::class, 'store'])->name('produtos.store');
    Route::get('admin/produtos/show/{id}', [App\Http\Controllers\admin\ProdutosController::class, 'show'])->name('produtos.show');
    Route::get('admin/produtos/edit/{id}', [App\Http\Controllers\admin\ProdutosController::class, 'edit'])->name('produtos.edit');
    Route::POST('admin/produtos/update/{id}', [App\Http\Controllers\admin\ProdutosController::class, 'update'])->name('produtos.update');
    Route::get('admin/produtos/destroy/{id}', [App\Http\Controllers\admin\ProdutosController::class, 'destroy'])->name('produtos.destroy');

    // Unidades
    Route::get('admin/unidades', [App\Http\Controllers\admin\UnidadesController::class, 'index'])->name('admin.unidades');
    Route::get('admin/unidades/create', [App\Http\Controllers\admin\UnidadesController::class, 'create'])->name('unidades.create');
    Route::POST('admin/unidades/create', [App\Http\Controllers\admin\UnidadesController::class, 'store'])->name('unidades.store');
    Route::get('admin/unidades/show/{id}', [App\Http\Controllers\admin\UnidadesController::class, 'show'])->name('unidades.show');
    Route::get('admin/unidades/edit/{id}', [App\Http\Controllers\admin\UnidadesController::class, 'edit'])->name('unidades.edit');
    Route::POST('admin/unidades/update/{id}', [App\Http\Controllers\admin\UnidadesController::class, 'update'])->name('unidades.update');
    Route::get('admin/unidades/destroy/{id}', [App\Http\Controllers\admin\UnidadesController::class, 'destroy'])->name('unidades.destroy');

    // Movimentacoes
    Route::get('admin/movimentacoes', [App\Http\Controllers\admin\MovimentacoesController::class, 'index'])->name('admin.movimentacoes');
    Route::get('admin/movimentacoes/create', [App\Http\Controllers\admin\MovimentacoesController::class, 'create'])->name('movimentacoes.create');
    Route::POST('admin/movimentacoes/create', [App\Http\Controllers\admin\MovimentacoesController::class, 'store'])->name('movimentacoes.store');
    Route::get('admin/movimentacoes/show/{id}', [App\Http\Controllers\admin\MovimentacoesController::class, 'show'])->name('movimentacoes.show');
    Route::get('admin/movimentacoes/edit/{id}', [App\Http\Controllers\admin\MovimentacoesController::class, 'edit'])->name('movimentacoes.edit');
    Route::POST('admin/movimentacoes/update/{id}', [App\Http\Controllers\admin\MovimentacoesController::class, 'update'])->name('movimentacoes.update');
    Route::get('admin/movimentacoes/destroy/{id}', [App\Http\Controllers\admin\MovimentacoesController::class, 'destroy'])->name('movimentacoes.destroy');

    // Relatorios (apenas Administradores)
    Route::middleware('admin.only')->group(function () {
        Route::get('admin/relatorios', [App\Http\Controllers\admin\RelatoriosController::class, 'index'])->name('admin.relatorios');
        Route::get('admin/relatorios/movimentacoes', [App\Http\Controllers\admin\RelatoriosController::class, 'movimentacoes'])->name('relatorios.movimentacoes');
        Route::get('admin/relatorios/movimentacoes/export', [App\Http\Controllers\admin\RelatoriosController::class, 'exportMovimentacoes'])->name('relatorios.movimentacoes.export');
        Route::get('admin/relatorios/produtos-por-unidade', [App\Http\Controllers\admin\RelatoriosController::class, 'produtosPorUnidade'])->name('relatorios.produtos_unidade');
        Route::get('admin/relatorios/entradas-saidas-produto', [App\Http\Controllers\admin\RelatoriosController::class, 'entradasSaidasPorProduto'])->name('relatorios.entradas_saidas_produto');
    });


    // Campos Customizados
    Route::get('admin/campos_customizados', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'index'])->name('admin.camposCustomizados');
    Route::any('campos_customizados/search', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'search'])->name('camposCustomizados.search');
    Route::get('admin/campos_customizados/edit', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'edit'])->name('camposCustomizados.edit');
    Route::get('admin/campos_customizados/create', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'create'])->name('camposCustomizados.create');
    Route::POST('admin/campos_customizados/create', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'store'])->name('camposCustomizados.store');
    Route::get('admin/campos_customizados/show/{id}', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'show'])->name('camposCustomizados.show');
    Route::POST('admin/campos_customizados/file/{id}', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'file'])->name('camposCustomizados.file');
    Route::get('admin/campos_customizados/edit/{id}', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'edit'])->name('camposCustomizados.edit');
    Route::POST('admin/campos_customizados/update/{id}', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'update'])->name('camposCustomizados.update');
    Route::get('admin/campos_customizado/destroy/{id}', [App\Http\Controllers\admin\CamposCustomizadosController::class, 'destroy'])->name('camposCustomizados.destroy');



    // Routas dos Formularios Lista-Respostas
    Route::any('admin/lista_resposta/{filter?}', [App\Http\Controllers\admin\ListaRespostasController::class, 'listaresposta'])->name('lista_resposta');
    Route::any('admin/lista_respostas/search', [App\Http\Controllers\admin\ListaRespostasController::class, 'search'])->name('lista_respostas.search');
    Route::get('admin/lista_respostas/edit', [App\Http\Controllers\admin\ListaRespostasController::class, 'edit'])->name('lista_respostas.edit');
    Route::get('admin/lista_respostas/create', [App\Http\Controllers\admin\ListaRespostasController::class, 'create'])->name('lista_respostas.create');
    Route::POST('admin/lista_respostas/create', [App\Http\Controllers\admin\ListaRespostasController::class, 'store'])->name('lista_respostas.store');
    Route::get('admin/lista_respostas/show/{id}', [App\Http\Controllers\admin\ListaRespostasController::class, 'show'])->name('lista_respostas.show');
    Route::POST('admin/lista_respostas/file/{id}', [App\Http\Controllers\admin\ListaRespostasController::class, 'file'])->name('lista_respostas.file');
    Route::get('admin/lista_respostas/edit/{id}', [App\Http\Controllers\admin\ListaRespostasController::class, 'edit'])->name('lista_respostas.edit');
    Route::POST('admin/lista_respostas/update/{id}', [App\Http\Controllers\admin\ListaRespostasController::class, 'update'])->name('lista_respostas.update');
    Route::get('admin/lista_respostas/destroy/{id}', [App\Http\Controllers\admin\ListaRespostasController::class, 'destroy'])->name('lista_respostas.destroy');


    // User (apenas Administradores)
    Route::middleware('admin.only')->group(function () {
        Route::get('admin/users', [App\Http\Controllers\admin\UsersController::class, 'index'])->name('admin.users');
        Route::get('admin/users/create', [App\Http\Controllers\admin\UsersController::class, 'create'])->name('users.create');
        Route::POST('admin/users/create', [App\Http\Controllers\admin\UsersController::class, 'store'])->name('users.store');
        Route::any('users/search', 'UserController@search')->name('users.search');
        Route::get('admin/users/edit', [App\Http\Controllers\admin\UsersController::class, 'edit'])->name('users.edit');
    });

    //Permission x user
    Route::get('users/{id}/role/{idRole}/detach', [App\Http\Controllers\admin\ACL\RoleUserController::class, 'detachRoleUser'])->name('users.role.detach');
    Route::post('users/{id}/roles', [App\Http\Controllers\admin\ACL\RoleUserController::class, 'attachRolesUser'])->name('users.roles.attach');
    Route::any('users/{id}/roles/create', [App\Http\Controllers\admin\ACL\RoleUserController::class, 'rolesAvailable'])->name('users.roles.available');
    Route::get('users/{id}/roles', [App\Http\Controllers\admin\ACL\RoleUserController::class, 'roles'])->name('users.roles');
    Route::get('roles/{id}/users', [App\Http\Controllers\admin\ACL\RoleUserController::class, 'users'])->name('roles.users');
});

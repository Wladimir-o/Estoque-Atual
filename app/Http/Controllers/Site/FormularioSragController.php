<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateFormulario_srag;
use App\Models\Noticia;
//use App\Models\Formulario_srag;
//use App\Models\CategoriaPhoto;
use Illuminate\Http\Request;
use App\Models\Paciente;

use function Ramsey\Uuid\v1;

class FormularioSragController extends Controller
{
    protected $noticiasRepositorio;
    protected $pacientesRepositorio;

    public function __construct(Noticia $noticiasRepositorio, Paciente $pacientesRepositorio)
    {
        $this->noticiasRepositorio = $noticiasRepositorio;
        $this->pacientesRepositorio = $pacientesRepositorio;
    }
    

    public function index()
    {   
        $noticias = $this->noticiasRepositorio->paginate();

        return view('Site.notifique.formulario_srag', compact('noticias'));
    }


    public function cadastrar(Request $request)
    {
    	$data = $request->all();
       
        // Primeiro Exemplo para Salvar Paciente .......
        //$paciente = new Paciente();
        //$paciente->nome = $data['nome_completo'];
        //$paciente->cpf = $data['cpf'];
        //$paciente->save();
        // .............................................

         // Segundo Exemplo para Salvar Paciente ................................
        $pacienteData = [];
        $pacienteData['nome'] = $data['nome_completo'];
        $pacienteData['cpf'] = $data['cpf'];
        $pacienteData['sexo'] = $data['sexo'];
        $pacienteData['raca'] = $data['raca'];
        $pacienteData['cns'] = $data['cns'];
        $pacienteData['comunidade'] = $data['comunidade'];
        $pacienteData['data_nascimento'] = $data['data_nascimento'];
        $pacienteData['idade'] = $data['Idade'];
        $pacienteData['gestante'] = $data['gestante'];
        $pacienteData['nome_mae'] = $data['nome_mae'];
        $pacienteData['outro_pais_paciente'] = $data['outro_pais_paciente'];
        $pacienteData['municipio_residencia'] = $data['municipio_residencia'];
        $pacienteData['logradouro'] = $data['logradouro'];
        $pacienteData['numero'] = $data['numero'];
        $pacienteData['complemento'] = $data['complemento'];
        $pacienteData['bairro'] = $data['bairro'];
        $pacienteData['telefone_paciente'] = $data['telefone_paciente'];
        $pacienteData['profissional_seguranca_saude'] = $data['profissional_seguranca_saude'];
        $pacienteData['ocupacao_essencial'] = $data['ocupacao_essencial'];
        $pacienteData['outro_pais_notificador'] = $data['outro_pais_notificador'];
        $pacienteData['cep'] = $data['cep'];
        $pacienteData['orientacao_sexual'] = $data['orientacao_sexual'];
        $pacienteData['identidade_genero'] = $data['identidade_genero'];
        $pacienteData['profissional_saude'] = $data['profissional_saude'];
        $pacienteData['serviço_publico'] = $data['serviço_publico'];
        $pacienteData['contato_profissional'] = $data['contato_profissional'];
        $pacienteData['srag'] = $data['srag'];
        $pacienteData['especificacao_evento'] = $data['especificacao_evento'];
        $pacienteData['internado'] = $data['internado'];
        $pacienteData['sintomatico'] = $data['sintomatico'];
        $pacienteData['morbidades_saude'] = $data['morbidades_saude'];
        $pacienteData['recebeu_vacina'] = $data['recebeu_vacina'];
        $pacienteData['coleta'] = $data['coleta'];
        $pacienteData['realizou_tomografia'] = $data['realizou_tomografia'];
        $pacienteData['nome_notificador'] = $data['nome_notificador'];
        $pacienteData['setor_notificador'] = $data['setor_notificador'];
        $pacienteData['unidade_notificadora'] = $data['unidade_notificadora'];
        $pacienteData['contato_notificante'] = $data['contato_notificante'];
        $pacienteData['email_notificante'] = $data['email_notificante'];
        $pacienteData['estado_notificacao'] = $data['estado_notificacao'];
        $pacienteData['municipio_notificacao'] = $data['municipio_notificacao'];
        $pacienteData['observacoes'] = $data['observacoes'];
        //dd($data);
        $this->pacientesRepositorio->create($pacienteData);

        session()->flash('message', 'Formulario cadastrado com sucesso');

       return redirect()->route('notifique_formulario');
    }

}

<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateFormulario_srag;
use App\Models\Formulario;
use App\Models\Noticia;
use App\Models\Agravo;
use App\Models\CamposCustomizados;
use App\Models\ResultadoDinamico;
use App\Models\FormDinamico;
//use App\Models\CategoriaPhoto;
use Illuminate\Http\Request;

/**
 * Summary of FormularioController
 */
class FormularioController extends Controller
{

    /**
     * Summary of __construct
     * @param Noticia $noticias
     */
    public function __construct(Noticia $noticias)
    {

        $this->repository = $noticias;
    }

    /**
     * Summary of index
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {

        $noticias = $this->repository->paginate();

        return view('site.notifique.formulario', compact('noticias'));
    }

    /**
     * Summary of indexDinamico
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function indexDinamico()
    {

        //$noticias = $this->repository->paginate();
        $noticias = [];
        $agravos = Agravo::where('ativo', 1)->get();

        return view('site.notifique.formulario_dinamico', compact('agravos'), compact('noticias'));
    }

    /**
     * Summary of montaDinamico
     * @param Request $request
     * @return bool|string
     */
    public function montaDinamico(Request $request)
    {
        // pega os campos do agravo informado
        $campos_customizados = CamposCustomizados::where('id_agravo', $request->id)->get();
        //dd($campos_customizados);
        $estrutura_geral = $this->montaEstruturaPorCampo($campos_customizados);
        // dd($estrutura_geral);
        if (isset($campos_customizados)) {
            // return $campos_customizados;
            return $estrutura_geral;
        } else {
            return false;
        }
    }

    /**
     * Summary of montaEstruturaPorCampo
     * @param mixed $campos
     * @return string
     */
    public function montaEstruturaPorCampo($campos)
    {

        $estrutura = '<div id="estrutura" class="form-group panel-box">';

        foreach ($campos as $campo) {

            if ($campo->tipo_do_campo == "opcao_unica") {

                $opcoes_r = explode(",", $campo->opcoes_resposta);

                $estrutura .= '<label class="text-bold">' . $campo->nome_campo . '</label><br>
                <select class="form-control" name="select_' . $campo->id . '_' . $campo->id_agravo . '" id="select_' . $campo->id . '_' . $campo->id_agravo . '">
                <option value=""> -- SELECIONE -- </option>';
                if (count($opcoes_r) > 0) {
                    foreach ($opcoes_r as $value) {
                        $estrutura .= '<option value="' . $value . '">' . $value . '</option>';
                    }
                } else {
                    $estrutura .= '<option value="' . $campo->opcoes_resposta . '">' . $campo->opcoes_resposta . '</option>';
                }

                $estrutura .= '</select> <br>';
            } elseif ($campo->tipo_do_campo == "lista") {

                $opcoes_r = explode(",", $campo->opcoes_resposta);
                $estrutura .= '<div class="form-group">
                                <label class="text-bold" for="exampleFormControlSelect2">' . $campo->nome_campo . '</label>
                                <select multiple class="form-control" id="lista_' . $campo->id . '_' . $campo->id_agravo . '[]" name="lista_' . $campo->id . '_' . $campo->id_agravo . '[]" >';
                if (count($opcoes_r) > 0) {
                    foreach ($opcoes_r as $value) {
                        $estrutura .= '<option value="' . $value . '">' . $value . '</option>';
                    }
                    $estrutura .= '</select>
                                               </div>
                                               <br>';
                } else {
                    $estrutura .= '<option value="' . $campo->opcoes_resposta . '">' . $campo->opcoes_resposta . '</option>
                                                </select>
                                                </div>';
                }
            } elseif ($campo->tipo_do_campo == "pode_marcar_varias_opcoes") {
                $estrutura .= '<label class="form-check-label text-bold" >' . $campo->nome_campo . '</label>';
                $opcoes_r = explode(",", $campo->opcoes_resposta);
                if (count($opcoes_r) > 0) {
                    foreach ($opcoes_r as $value) {
                        $estrutura .= '<div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="' . $value . '" id="check_' . $campo->id . '_' . $campo->id_agravo . '[]" name="check_' . $campo->id . '_' . $campo->id_agravo . '[]">
                                    <label class="form-check-label" for="check_' . $campo->id . '_' . $campo->id_agravo . '">
                                    ' . $value . '
                                    </label>
                                    </div>';
                    }
                } else {
                    $estrutura .= '<div class="form-check">
                        <input class="form-check-input" type="checkbox" value="' . $campo->opcoes_resposta . '" id="check_' . $campo->id . '_' . $campo->id_agravo . '" name="check_' . $campo->id . '_' . $campo->id_agravo . '">
                        <label class="form-check-label" for="check_' . $campo->id . '_' . $campo->id_agravo . '">
                        ' . $campo->opcoes_resposta . '
                        </label>
                        </div>';
                }
                $estrutura .= '<br>';
            } elseif ($campo->tipo_do_campo == "data") {
                $estrutura .= '
                <label class="form-check-label text-bold" for="inputdata_' . $campo->id . '_' . $campo->id_agravo . '">' . $campo->nome_campo . '</label>
                <div class="form-group" style="width: 30%;">
                    <input class="form-control" type="text" placeholder="Informe a data.." id="inputdata_' . $campo->id . '_' . $campo->id_agravo . '" name="inputdata_' . $campo->id . '_' . $campo->id_agravo . '">
                </div>
                <br>
                <script>
                $( "#inputdata_' . $campo->id . '_' . $campo->id_agravo . '" ).datepicker({
                    format: "dd/mm/yyyy",
                    language: "pt-BR"
                });
                </script>
                ';
            } elseif ($campo->tipo_do_campo == "campo_aberto") {

                $estrutura .= '<div class="form-group">
                                <label class="form-check-label text-bold" for="inputtext_' . $campo->id . '_' . $campo->id_agravo . '">' . $campo->nome_campo . '</label>
                                <input type="text" class="form-control" id="inputtext_' . $campo->id . '_' . $campo->id_agravo . '" name="inputtext_' . $campo->id . '_' . $campo->id_agravo . '" placeholder="">
                                </div> <br>';
            }
        }
        $estrutura .= "</div>";
        return $estrutura;
    }


    /**
     * Summary of cadastrar
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|mixed
     */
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
        //  $pacienteData['profissional_seguranca_saude'] = $data['profissional_seguranca_saude'];
        //  $pacienteData['ocupacao_essencial'] = $data['ocupacao_essencial'];
        $pacienteData['estado_residencia'] = $data['estado_residencia']; //TODO : ajustar esse campo no banco, o certo é estado residencia
        $pacienteData['nome_comunidade'] = $data['nome_comunidade'];
        $pacienteData['cep'] = $data['cep'];
        $pacienteData['orientacao_sexual'] = $data['orientacao_sexual'];
        $pacienteData['identidade_genero'] = $data['identidade_genero'];
        // $pacienteData['profissional_saude'] = $data['profissional_saude'];
        // $pacienteData['servico_publico'] = $data['servico_publico'];
        // $pacienteData['contato_profissional'] = $data['contato_profissional'];
        //  $pacienteData['especificacao_evento'] = $data['especificacao_evento'];
        //  $pacienteData['internado'] = $data['internado'];
        //  $pacienteData['sintomatico'] = $data['sintomatico'];
        //  $pacienteData['morbidades_saude'] = $data['morbidades_saude'];
        //  $pacienteData['recebeu_vacina'] = $data['recebeu_vacina'];
        //  $pacienteData['coleta'] = $data['coleta'];
        //  $pacienteData['realizou_tomografia'] = $data['realizou_tomografia'];
        $pacienteData['nome_notificador'] = $data['nome_notificador'];
        $pacienteData['setor_notificador'] = $data['setor_notificador'];
        $pacienteData['unidade_notificadora'] = $data['unidade_notificadora'];
        $pacienteData['contato_notificante'] = $data['contato_notificante'];
        $pacienteData['email_notificante'] = $data['email_notificante'];
        $pacienteData['estado_notificacao'] = $data['estado_notificacao'];
        $pacienteData['municipio_notificacao'] = $data['municipio_notificacao'];
        //  $pacienteData['observacoes'] = $data['observacoes'];
        // dd($pacienteData);
        //dd($data);
        $dataDinamico = [];
        $cont = 0;

        $formulario = FormDinamico::create($pacienteData);

        foreach ($data as $key => $value) {

            if (mb_strpos($key, 'select') !== false) {
                $divide = explode("_", $key);
                $dataDinamico[$cont]['id_campo_customizado'] = $divide[1];
                $dataDinamico[$cont]['id_agravo'] = $divide[2];
                $dataDinamico[$cont]['resposta'] = $value;
                $dataDinamico[$cont]['id_formulario_dinamico'] = $formulario->id;
            } elseif (mb_strpos($key, 'lista') !== false) {
                $value_processando = "";
                foreach($value as $arrayRespostaLista){
                    $value_processando .= $arrayRespostaLista . ", ";
                }
                $value_final = substr($value_processando, 0, -2);  
                
                $divide = explode("_", $key);
                $dataDinamico[$cont]['id_campo_customizado'] = $divide[1];
                $dataDinamico[$cont]['id_agravo'] = $divide[2];
                $dataDinamico[$cont]['resposta'] = $value_final;
                $dataDinamico[$cont]['id_formulario_dinamico'] = $formulario->id;
            } elseif (mb_strpos($key, 'check') !== false) {
                $divide = explode("_", $key);
                $value_processando = "";
                foreach($value as $arrayRespostaCheck){
                    $value_processando .= $arrayRespostaCheck . ", ";
                }
                $value_final = substr($value_processando, 0, -2);

                $dataDinamico[$cont]['id_campo_customizado'] = $divide[1];
                $dataDinamico[$cont]['id_agravo'] = $divide[2];
                $dataDinamico[$cont]['resposta'] = $value_final;
                $dataDinamico[$cont]['id_formulario_dinamico'] = $formulario->id;
            } elseif (mb_strpos($key, 'inputtext') !== false) {
                $divide = explode("_", $key);
                $dataDinamico[$cont]['id_campo_customizado'] = $divide[1];
                $dataDinamico[$cont]['id_agravo'] = $divide[2];
                $dataDinamico[$cont]['resposta'] = $value;
                $dataDinamico[$cont]['id_formulario_dinamico'] = $formulario->id;
            } elseif (mb_strpos($key, 'inputdata') !== false) {
                $divide = explode("_", $key);
                $dataDinamico[$cont]['id_campo_customizado'] = $divide[1];
                $dataDinamico[$cont]['id_agravo'] = $divide[2];
                $dataDinamico[$cont]['resposta'] = $value;
                $dataDinamico[$cont]['id_formulario_dinamico'] = $formulario->id;
            }
            $cont++;
        }

        // inseri os dados dinamicamente
        foreach ($dataDinamico as $value) {
            ResultadoDinamico::create($value);
        }



        session()->flash('message', 'Formulario cadastrado com sucesso');

        return redirect()->route('notifique_formulario_dinamico');
    }
}
